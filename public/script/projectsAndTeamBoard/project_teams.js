document.addEventListener('DOMContentLoaded', function () {
    console.log('Project teams module initialized');

    // Storage key for teams (client-side until server DB available)
    const teamsKey = 'teams.v1';
    const bc = ('BroadcastChannel' in window) ? new BroadcastChannel('teamboard-manager') : null;

    // Popup elements
    const teamPopup = document.getElementById('addTeamPopup');
    const teamForm = document.getElementById('add-team-form');
    const cancelTeamBtn = document.getElementById('cancelAddTeam');
    const addTeamBtn = document.getElementById('addTeamButton');

    // Helpers
    function generateId() { 
        return Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 8); 
    }

    function getCurrentProjectContext() {
        const urlParams = new URLSearchParams(window.location.search);
        const projectId = urlParams.get('projectId'); // from projects.js
        if (projectId) return { projectId, source: 'url' };
        const sessionProject = sessionStorage.getItem('currentProject');
        if (sessionProject) return { ...JSON.parse(sessionProject), source: 'session' };
        return { projectId: null, projectName: null, source: 'default' };
    }

    // Empty message handling
    function EmptyMsgDisplayTeams() {
        const raw = localStorage.getItem(teamsKey);
        const emptyMsg = document.getElementById('EmptyMsg-Teams');
        if (!raw || raw == '[]') {
            if (emptyMsg) emptyMsg.style.display = '';
        } else {
            if (emptyMsg) emptyMsg.style.display = 'none';
        }
    }

    // *** Will be changed to use server-side storage in future ***
    // Load/save
    function loadTeams() {
        try {
            const raw = localStorage.getItem(teamsKey);
            if (!raw || raw == '[]') return [];
            return JSON.parse(raw);
        } catch (e) { console.warn('Failed to load teams', e); return []; }
    }

    // *** Will be changed to use server-side storage in future ***
    function saveTeams(arr) {
        const raw = JSON.stringify(arr, null, 2);
        localStorage.setItem(teamsKey, raw);
        try { if (bc) bc.postMessage({ type: 'teams-updated', payload: raw }); } catch (e) { }
        EmptyMsgDisplayTeams();
    }

    // Initialize
    let teams = loadTeams();

    // Create team card
    function createTeamElement(team) {
        const div = document.createElement('div');
        div.className = 'team-card';
        div.dataset.id = team.id;

        const header = document.createElement('div'); 
        header.className = 'team-header';

        const title = document.createElement('h3'); 
        title.textContent = team.teamName;
        
        header.appendChild(title);

        const details = document.createElement('div'); 
        details.className = 'team-details';

        const meta = document.createElement('div'); 
        meta.className = 'team-meta';

        meta.innerHTML = `
        <div><strong>Leader:</strong> ${team.teamLeader || '—'}</div>
        <div><strong>Members:</strong> ${ (team.members || []).length || '0' }</div>`;

        const actions = document.createElement('div'); 
        actions.className = 'team-actions';

        // View respective team board button
        const viewBtn = document.createElement('button'); 
        viewBtn.type = 'button'; 
        viewBtn.className = 'view-team-button'; 
        viewBtn.textContent = 'Open Team';
        viewBtn.addEventListener('click', function () {
            // set session context and navigate to teamboard
            const context = getCurrentProjectContext();
            const payload = {
                teamId: team.id, teamName: team.teamName || '', 
                projectId: team.projectId || context.projectId || null, 
                projectName: context.projectName || null 
            };
            try { sessionStorage.setItem('currentTeam', JSON.stringify(payload)); } catch (e) { }
            // navigate to team board (server route expected to resolve)
            window.open(`teamboard?teamId=${team.id}`, '_self');
        });

        const editBtn = document.createElement('button'); 
        editBtn.type = 'button'; 
        editBtn.className = 'edit-team-button'; editBtn.textContent = 'Edit';
        editBtn.addEventListener('click', function () { editTeam(team.id); });

        // build structure of team card
        actions.appendChild(viewBtn); 
        actions.appendChild(editBtn);

        details.appendChild(meta); 
        details.appendChild(actions);

        div.appendChild(header); 
        div.appendChild(details);

        return div;
    }

    // Render teams
    function renderTeams() {
        const teamsArea = document.querySelector('.teams-area') || document.querySelector('.main-content');
        if (!teamsArea) return;
        
        // Remove existing team cards / refresh
        teamsArea.querySelectorAll('.team-card').forEach(card => card.remove());

        const context = getCurrentProjectContext();
        const currentProjectId = context && context.projectId ? context.projectId : null;
        const list = (teams || []).filter(t => currentProjectId ? (t.projectId && t.projectId === currentProjectId) : true);
        if (!list || list.length === 0) { EmptyMsgDisplayTeams(); return; }
        list.forEach(t => teamsArea.appendChild(createTeamElement(t)));
        EmptyMsgDisplayTeams();
    }

    // Popup show/hide
    function openTeamPopup() { 
        if (!teamPopup) return; 
        teamPopup.classList.add('open'); 
        const first = teamPopup.querySelector('input, textarea, button'); 
        if (first) first.focus(); 
    }
    function closeTeamPopup() { 
        if (!teamPopup) return; 
        teamPopup.classList.remove('open'); 
        try { 
            if (teamForm) { 
                teamForm.removeAttribute('data-editing'); 
            teamForm.reset(); 
            } const del = teamPopup.querySelector('#deleteTeamButton'); if (del) del.remove(); 
        } catch (e) { } 
    }

    // Event bindings
    if (addTeamBtn) addTeamBtn.addEventListener('click', function (e) { e.preventDefault(); if (teamForm) teamForm.reset(); openTeamPopup(); });
    if (cancelTeamBtn) cancelTeamBtn.addEventListener('click', function () { closeTeamPopup(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeTeamPopup(); });

    // Edit team
    function editTeam(teamId) {
        const team = teams.find(t => t.id === teamId); 
        if (!team || !teamForm) return;
        teamForm.setAttribute('data-editing', teamId);
        teamForm.teamName.value = team.teamName || '';

        const membersInput = teamForm.querySelector('[name="members"]');
        if (membersInput) membersInput.value = (team.members || []).join(', ');

        const leaderInput = teamForm.querySelector('[name="teamLeader"]');
        if (leaderInput) leaderInput.value = team.teamLeader || '';
        
        const titleEl = document.getElementById('addTeamTitle'); if (titleEl) titleEl.textContent = 'Edit team';
        // add delete button
        const actions = teamPopup.querySelector('.popup-actions');
        if (actions && !teamPopup.querySelector('#deleteTeamButton')) {
            const del = document.createElement('button'); del.type = 'button'; del.id = 'deleteTeamButton'; del.className = 'delete-team-button'; del.textContent = 'Delete';
            del.addEventListener('click', function () {
                if (!confirm('Delete this team? This cannot be undone.')) return;
                const idx = teams.findIndex(t => t.id === teamId); if (idx >= 0) { teams.splice(idx, 1); saveTeams(teams); renderTeams(); }
                closeTeamPopup();
            });
            const cancel = actions.querySelector('#cancelAddTeam'); 
            if (cancel) actions.insertBefore(del, cancel); 
            else actions.appendChild(del);
        }
        openTeamPopup();
    }

    // Form submit
    if (teamForm) {
        teamForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(teamForm);
            const editingId = teamForm.getAttribute('data-editing');
            const context = getCurrentProjectContext();
            const projectId = context.projectId || null;
            const teamData = {
                teamName: (formData.get('teamName') || '').trim(),
                teamLeader: (formData.get('teamLeader') || '').toString().trim(),
                members: (formData.get('members') || '').toString().split(',').map(s => s.trim()).filter(Boolean),
                projectId: projectId
            };
            if (editingId) {
                const t = teams.find(x => x.id === editingId);
                if (t) { Object.assign(t, teamData); saveTeams(teams); renderTeams(); }
            } else {
                const newTeam = { 
                    id: generateId(), ...teamData 
                }; 
                teams.push(newTeam); 
                saveTeams(teams); 
                renderTeams();
            }
            closeTeamPopup();
        });
    }

    // Initial render
    renderTeams();

    // Listen for storage changes
    window.addEventListener('storage', function (e) {
        if (e.key !== teamsKey) return;
        try {
            if (e.newValue === null) { teams = []; renderTeams(); return; }
            const updated = JSON.parse(e.newValue);
            if (!Array.isArray(updated)) return;
            teams = updated; renderTeams(); EmptyMsgDisplayTeams();
        } catch (err) { console.error('Failed to update teams from storage:', err); }
    });
});