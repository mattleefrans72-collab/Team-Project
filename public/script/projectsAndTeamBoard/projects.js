document.addEventListener('DOMContentLoaded', function () {

    const currentUser = window.__USER || null;
    const userPermission = (currentUser && currentUser.permission) || window.USER_PERMISSION || document.body.dataset.userPermission || 'employee'; 

    // API base for projects
    const API_BASE = '/TeamProjectManage/public/index.php/api/projects';

    // Popup elements
    const projectPopup = document.getElementById('addProjectPopup');
    const projectForm = document.getElementById('add-project-form');
    const cancelProjectBtn = document.getElementById('cancelAddProject');
    const addProjectBtn = document.getElementById('addProjectButton');

    // Popup controls
    function openProjectPopup() {
        if (!projectPopup) return;
        projectPopup.classList.add('open');
        const first = projectPopup.querySelector('input, textarea, button');
        if (first) first.focus();
    }

    function closeProjectPopup() {
        if (!projectPopup) return;
        projectPopup.classList.remove('open');
        // cleanup edit state
        try {
            if (projectForm) {
                projectForm.removeAttribute('data-editing');
                projectForm.reset();
            }
            const titleElement = document.getElementById('addProjectTitle');
            if (titleElement) titleElement.textContent = 'Create a new project';
            // remove any delete button added during edit
            const delBtn = projectPopup.querySelector('#deleteProjectButton');
            if (delBtn) delBtn.remove();
        } catch (e) {
            // low risk cleanup failure
        }
    }

    // Event listeners for popup
    if (addProjectBtn) {
        addProjectBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (projectForm) projectForm.reset();
            openProjectPopup();
        });
    }

    if (cancelProjectBtn) {
        cancelProjectBtn.addEventListener('click', function () {
            closeProjectPopup();
        });
    }

    // Close on ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeProjectPopup();
        }
    });

    // ID generator
    function generateId() {
        return Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 8);
    }


    // Empty message handling
    function EmptyMsgDisplayProjects() {
        const emptyMsg = document.getElementById('EmptyMsg-Projects');
        if (!projects || projects.length === 0) {
            if (emptyMsg) emptyMsg.style.display = '';
        } else {
            if (emptyMsg) emptyMsg.style.display = 'none';
        }
    }

    // API helpers
    async function fetchProjectsFromDatabase() {
        try {
            const res = await fetch(API_BASE);
            if (!res.ok) return [];
            const data = await res.json();
            return (data || []).map(p => ({
                id: p.id,
                projectName: p.project_name || '',
                startDate: p.start_date || '',
                endDate: p.end_date || ''
            }));
        } catch (e) { console.warn('Failed to fetch projects', e); return []; }
    }

    async function createProjectInDatabase(payload) {
        const res = await fetch(API_BASE, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
        if (!res.ok) return null;
        try {
            return await res.json();
        } catch (e) {
            console.warn('Create project response not JSON');
            return null;
        }
    }

    async function updateProjectInDatabase(payload) {
        const res = await fetch(`${API_BASE}/update`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
        if (!res.ok) return null;
        try {
            return await res.json();
        } catch (e) {
            console.warn('Update project response not JSON');
            return null;
        }
    }

    async function deleteProjectInDatabase(id) {
        const res = await fetch(`${API_BASE}/delete`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
        return res.ok ? await res.json() : null;
    }

    // Initialize data
    let projects = [];

    // Create project element for display
    function createProjectElement(project) {
        const div = document.createElement('div');
        div.className = 'project-card';
        div.dataset.id = project.id;

        const header = document.createElement('div');
        header.className = 'project-header';
        
        const title = document.createElement('h3');
        title.textContent = project.projectName;
        
        header.appendChild(title);

        const details = document.createElement('div');
        details.className = 'project-details';

        const meta = document.createElement('div');
        meta.className = 'project-meta';
        meta.innerHTML = `
            <div><strong>Start Date:</strong> ${project.startDate || 'N/A'}</div>
            <div><strong>Target End:</strong> ${project.endDate || 'N/A'}</div>
        `;

        const actions = document.createElement('div');
        actions.className = 'project-actions';
        
        const viewBtn = document.createElement('button');
        viewBtn.textContent = 'View Teams';
        viewBtn.className = 'view-team-button';
        viewBtn.addEventListener('click', function() {
            viewProjectTeams(project.id);
        });

        // Edit button for managers only — append only when permission is manager
        const editBtn = document.createElement('button');
        editBtn.textContent = 'Edit Project';
        editBtn.className = 'edit-project-button';
        editBtn.addEventListener('click', function () { editProject(project.id); });

        actions.appendChild(viewBtn);
        if (userPermission === 'manager') {
            actions.appendChild(editBtn);
        }

        details.appendChild(meta);
        details.appendChild(actions);

        div.appendChild(header);
        div.appendChild(details);

        return div;
    }

    // Render functions
    function renderProjects() {
        const projectsArea = document.querySelector('.projects-area');
        if (!projectsArea) return;

        // Remove existing project cards / refresh
        projectsArea.querySelectorAll('.project-card').forEach(card => card.remove());

        if (!projects || projects.length === 0) {
            EmptyMsgDisplayProjects();
            return;
        }

        projects.forEach(project => projectsArea.appendChild(createProjectElement(project)));

        EmptyMsgDisplayProjects();
    }

    // Project form submission
    if (projectForm) {
        projectForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(projectForm);
            const editingId = projectForm.getAttribute('data-editing');

            try {
                if (editingId) {
                    // Update existing project via API
                    const payload = {
                        id: editingId,
                        projectName: (formData.get('projectName') || '').trim(),
                        startDate: formData.get('startDate'),
                        endDate: formData.get('endDate'),
                    };
                    const res = await updateProjectInDatabase(payload); // res for response
                    if (!res || res.error) throw new Error(res && res.error ? res.error : 'Update failed');
                } else {
                    // Create new project via API
                    const payload = {
                        projectName: (formData.get('projectName') || '').trim(),
                        startDate: formData.get('startDate') || null,
                        endDate: formData.get('endDate') || null
                    };
                    const res = await createProjectInDatabase(payload); // res for response
                    if (!res || res.error) throw new Error(res && res.error ? res.error : 'Create failed');
                }
            } catch (e) {
                console.warn('Project save failed', e);
                alert('Failed to save project. Please try again.');
                return;
            }

            // refresh list from server
            projects = await fetchProjectsFromDatabase();
            renderProjects();

            // Close popup and reset form
            closeProjectPopup();
        });
    }

    // Helper functions for team management
    function viewProjectTeams(projectId) {
        const project = projects.find(p => p.id === projectId);
        if (!project) return;
        // Navigate to project teams page using query params (server will receive and render)
        window.open(`project_teams?projectId=${project.id}&projectName=${encodeURIComponent(project.projectName || '')}`, '_self');
    }

    // edit functionality
    function editProject(projectId) {
        const project = projects.find(p => p.id === projectId);
        if (!project) return;

        // fill the popup form with existing values
        if (!projectForm) return;
        projectForm.setAttribute('data-editing', projectId);
        projectForm.projectName.value = project.projectName || '';
        projectForm.startDate.value = project.startDate || '';
        projectForm.endDate.value = project.endDate || '';

        // change title
        const titleElement = document.getElementById('addProjectTitle');
        if (titleElement) titleElement.textContent = 'Edit project';

        // add a delete button to popup actions
        const actions = projectPopup.querySelector('.popup-actions');
        if (actions && !projectPopup.querySelector('#deleteProjectButton')) {
            const del = document.createElement('button');
            del.type = 'button';
            del.id = 'deleteProjectButton';
            del.className = 'delete-project-button';
            del.textContent = 'Delete';
            del.addEventListener('click', async function () {
                if (!confirm('Delete this project? This cannot be undone.')) return;
                try {
                    await deleteProjectInDatabase(projectId);
                } catch (e) {
                    console.warn('Failed to delete project via API', e);
                    const index = projects.findIndex(p => p.id === projectId);
                    if (index >= 0) projects.splice(index, 1);
                }
                projects = await fetchProjectsFromDatabase();
                renderProjects();
                closeProjectPopup();
            });
            // put delete before the cancel button
            const cancelBtnLocal = actions.querySelector('#cancelAddProject');
            if (cancelBtnLocal) actions.insertBefore(del, cancelBtnLocal);
            else actions.appendChild(del);
        }

        openProjectPopup();
    }

    // Initial load and render
    (async function init() {
        projects = await fetchProjectsFromDatabase();
        renderProjects();
    })();
});