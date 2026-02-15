document.addEventListener('DOMContentLoaded', function () {

    // API base for teams
    const API_BASE = '/TeamProjectManage/public/index.php/api/teams';

    // Popup elements
    const teamPopup = document.getElementById('addTeamPopup');
    const teamForm = document.getElementById('add-team-form');
    const cancelTeamBtn = document.getElementById('cancelAddTeam');
    const addTeamBtn = document.getElementById('addTeamButton');
    let teamFormMessageTimer = null;


    function showTeamFormMessage(message) {
        if (!teamForm) return;
        let messageEl = teamForm.querySelector('.team-form-message');
        if (!messageEl) {
            messageEl = document.createElement('div');
            messageEl.className = 'team-form-message';
            messageEl.style.marginBottom = '10px';
            messageEl.style.color = '#b00020';
            messageEl.style.fontWeight = '600';
            messageEl.style.fontSize = '0.95rem';
            teamForm.prepend(messageEl);
        }
        messageEl.textContent = message || '';
        if (teamFormMessageTimer) {
            clearTimeout(teamFormMessageTimer);
        }
        teamFormMessageTimer = setTimeout(function () {
            if (messageEl) messageEl.textContent = '';
        }, 2000);
    }

    // normalize members into array of objects: { id, name, role }
    function normalizeMembers(raw) {
        if (!raw) return [];
        // already an array of objects
        if (Array.isArray(raw)) {
            return raw.map(m => {
                if (m && typeof m === 'object') return { id: m.id || m.user_id || m.userId || m.ID || null, name: m.name || m.full_name || m.username || '', role: m.role || '' };
                // primitive values (ids or names)
                return { id: typeof m === 'number' ? m : (m ? m.toString() : null), name: typeof m === 'string' ? m : '' , role: '' };
            }).filter(Boolean);
        }
        // json string
        if (typeof raw === 'string') {
            try {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) return normalizeMembers(parsed);
            } catch (e) { }
            // comma separated ids/names
            return raw.split(',').map(s => ({ id: s.trim(), name: s.trim(), role: '' })).filter(Boolean);
        }
        return [];
    }

    function getCurrentProjectContext() {
        const urlParams = new URLSearchParams(window.location.search);
        const projectId = urlParams.get('projectId'); // from projects.js or link
        if (projectId) return { projectId, source: 'url' };
        if (window.__CURRENT_PROJECT && window.__CURRENT_PROJECT.projectId) return { projectId: window.__CURRENT_PROJECT.projectId, projectName: window.__CURRENT_PROJECT.projectName, source: 'server' };
        return { projectId: null, projectName: null, source: 'default' };
    }

    // Empty message handling
    function EmptyMsgDisplayTeams() {
        const emptyMsg = document.getElementById('EmptyMsg-Teams');
        if (!teams || teams.length === 0) {
            if (emptyMsg) emptyMsg.style.display = '';
        } else {
            if (emptyMsg) emptyMsg.style.display = 'none';
        }
    }

    // API/database helpers
    async function fetchTeamsFromDatabase(projectId) {
        if (!projectId) {
            console.log('Project teams unable to fetch: no project context');
            return [];
        }
        try {
            const res = await fetch(`${API_BASE}?projectId=${encodeURIComponent(projectId)}`);
            console.log('Fetched teams for project', projectId, res);
            const contentType = res.headers.get('content-type') || '';
            const bodyText = await res.text();
            if (!res.ok) {
                // Debug info for non-ok response
                console.warn('Failed to fetch teams: response not ok', {
                    status: res.status,
                    url: res.url,
                    preview: bodyText.slice(0, 200)
                });
                return [];
            }
            if (!contentType.includes('application/json')) {
                // Debug info for non-JSON response
                console.warn('Teams API returned non-JSON response', {
                    status: res.status,
                    url: res.url,
                    contentType,
                    preview: bodyText.slice(0, 200)
                });
                return [];
            }
            let data;
            try {
                console.log('Parsing teams JSON response', { url: res.url, contentType, preview: bodyText.slice(0, 200) });
                data = JSON.parse(bodyText);
            } catch (e) {
                console.warn('Failed to parse teams JSON', {
                    error: e,
                    preview: bodyText.slice(0, 200)
                });
                return [];
            }
            if (!Array.isArray(data)) {
                console.warn('Fetched teams data is not an array', data);
                return [];
            }
            return data;
        } catch (e) {
            console.warn('Failed to fetch teams', e);
            return [];
        }
    }

    async function createTeamInDatabase(payload) {
        const res = await fetch(API_BASE, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
        const text = await res.text();
        if (!res.ok) return { error: 'Failed to save team.' };
        try { return JSON.parse(text); } catch (e) { return { error: 'Invalid server response.' }; }
    }

    async function updateTeamInDatabase(payload) {
        const res = await fetch(`${API_BASE}/update`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
        const text = await res.text();
        if (!res.ok) return { error: 'Failed to save team.' };
        try { return JSON.parse(text); } catch (e) { return { error: 'Invalid server response.' }; }
    }

    async function deleteTeamInDatabase(id) {
        const res = await fetch(`${API_BASE}/delete`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
        return res.ok ? await res.json() : null;
    }

    // Initialize
    let teams = [];
    const CURRENT_USER = window.__USER || null;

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
        if (team._isCurrentUserLeader) {
            const badge = document.createElement('span'); badge.className = 'leader-badge'; badge.textContent = ' - Team Leader';
            title.appendChild(badge);
        }

        const details = document.createElement('div'); 
        details.className = 'team-details';

        const meta = document.createElement('div'); 
        meta.className = 'team-meta';

        const membersArr = Array.isArray(team.membersList) ? team.membersList : normalizeMembers(team.members);

        let leaderNames = '—';
        if (Array.isArray(team.teamLeaders) && team.teamLeaders.length > 0) {
             // take the first one since single leader
             const l = team.teamLeaders[0];
             leaderNames = l.name || l.full_name || l.username || l;
        } else if (team.teamLeader) {
            leaderNames = team.teamLeader;
        }
        const taskCount = team.taskCount;
        meta.innerHTML = `
        <div><strong>Leader:</strong> ${leaderNames}</div>
        <div><strong>Members:</strong> ${ team.memberCount || membersArr.length || '0' }</div>
        <div><strong>Number of Tasks:</strong> ${taskCount}</div>`;

        const actions = document.createElement('div'); 
        actions.className = 'team-actions';

        // View respective team board button
        const viewBtn = document.createElement('button'); 
        viewBtn.type = 'button'; 
        viewBtn.className = 'view-team-button'; 
        viewBtn.textContent = 'Open Team';
        viewBtn.addEventListener('click', function () {
            const context = getCurrentProjectContext();
            const projectId = team.projectId || context.projectId || null;
            // navigate to team board using query string; server should validate and set session if desired
            window.open(`teamboard?teamId=${encodeURIComponent(team.id)}&projectId=${encodeURIComponent(projectId)}`, '_self');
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
        const currentProjectId = context && context.projectId ? String(context.projectId) : null;
        let list = (teams || []).filter(t => currentProjectId ? (t.projectId && String(t.projectId) === currentProjectId) : true);
        // Cache members array and count on each team
        list = list.map(t => {
            const membersList = normalizeMembers(t.members);
            return Object.assign({}, t, { membersList, memberCount: membersList.length });
        });
        // Role-based visibility: employees only see teams they are a member of
        if (CURRENT_USER && CURRENT_USER.permission === 'employee') {
            list = list.filter(t => {
                const members = normalizeMembers(t.members);
                return members.some(m => String(m.id) === String(CURRENT_USER.id));
            });
        }
        // Mark teams where current user is a team leader
        if (CURRENT_USER) {
            list = list.map(t => {
                const members = normalizeMembers(t.members);
                const isLeader = Array.isArray(t.teamLeaders) ? t.teamLeaders.some(l => String(l.id) === String(CURRENT_USER.id)) : members.some(m => m.role === 'teamleader' && String(m.id) === String(CURRENT_USER.id));
                return Object.assign({}, t, { _isCurrentUserLeader: !!isLeader });
            });
        }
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

        const membersSelect = teamForm.querySelector('[name="members[]"]');
        const members = normalizeMembers(team.members);
        if (membersSelect) {
            // clear existing selection
            Array.from(membersSelect.options).forEach(opt => opt.selected = false);
            members.forEach(m => {
                const id = (m.id !== null && m.id !== undefined) ? String(m.id) : null;
                if (!id) return;
                const opt = membersSelect.querySelector(`option[value="${id}"]`);
                if (opt) opt.selected = true;
            });
        }

        const leaderSelect = teamForm.querySelector('[name="teamLeader"]');
        if (leaderSelect) {
            if (Array.isArray(team.teamLeaders) && team.teamLeaders.length) {
                leaderSelect.value = String(team.teamLeaders[0].id || team.teamLeaders[0].user_id || team.teamLeaders[0].ID || '');
            } else if (team.teamLeader && isNaN(team.teamLeader)) {
                // fallback: try to match by name
                const found = Array.from(leaderSelect.options).find(o => o.textContent.trim() === String(team.teamLeader).trim());
                if (found) leaderSelect.value = found.value;
            } else {
                leaderSelect.value = team.teamLeader ? String(team.teamLeader) : '';
            }
        }
        
        const titleEl = document.getElementById('addTeamTitle'); if (titleEl) titleEl.textContent = 'Edit team';
        // add delete button
        const actions = teamPopup.querySelector('.popup-actions');
        if (actions && !teamPopup.querySelector('#deleteTeamButton')) {
            const del = document.createElement('button'); del.type = 'button'; del.id = 'deleteTeamButton'; del.className = 'delete-team-button'; del.textContent = 'Delete';
            del.addEventListener('click', async function () {
                if (!confirm('Delete this team? This cannot be undone.')) return;
                await deleteTeamInDatabase(teamId);
                const context = getCurrentProjectContext();
                teams = await fetchTeamsFromDatabase(context.projectId);
                renderTeams();
                closeTeamPopup();
            });
            const cancel = actions.querySelector('#cancelAddTeam'); 
            if (cancel) actions.insertBefore(del, cancel); 
            else actions.appendChild(del);
        }
        openTeamPopup();
    }

    // Form submit (create or update in database)
    if (teamForm) {
        teamForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const formData = new FormData(teamForm);
            const editingId = teamForm.getAttribute('data-editing');
            const context = getCurrentProjectContext();
            const projectId = context.projectId || null;
            // collect members and leader ID
            const membersSelect = teamForm.querySelector('[name="members[]"]');
            const leaderSelect = teamForm.querySelector('[name="teamLeader"]');
            const membersArr = [];
            if (membersSelect) {
                Array.from(membersSelect.selectedOptions).forEach(o => {
                    const v = o.value; if (v) membersArr.push(Number(isNaN(v) ? v : Number(v)));
                });
            }
            const leadersArr = [];
            if (leaderSelect && leaderSelect.value) {
                const lv = leaderSelect.value; leadersArr.push(Number(isNaN(lv) ? lv : Number(lv)));
            }

            const payload = {
                teamName: (formData.get('teamName') || '').trim(),
                leaders: leadersArr,
                members: membersArr,
                projectId: projectId
            };
            if (editingId) {
                payload.id = editingId;
                const result = await updateTeamInDatabase(payload);
                if (result && result.error) {
                    showTeamFormMessage(result.error);
                    return;
                }
            } else {
                const result = await createTeamInDatabase(payload);
                if (result && result.error) {
                    showTeamFormMessage(result.error);
                    return;
                }
            }
            const context2 = getCurrentProjectContext();
            teams = await fetchTeamsFromDatabase(context2.projectId);
            renderTeams();
            closeTeamPopup();
        });
    }

    // Initial load and render
    (async function init() {
        const context = getCurrentProjectContext();
        if (context.projectId) {
            teams = await fetchTeamsFromDatabase(context.projectId);
        }
        renderTeams();
    })();
});