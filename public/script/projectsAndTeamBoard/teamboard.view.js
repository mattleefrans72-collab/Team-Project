document.addEventListener('DOMContentLoaded', function () {
    // Task rendering for items to be stored in localStorage
    const tasksKey = 'tasks.v1';

    // Load and display project information for team board
    function loadTeamInfo() {
        const projectNameEl = document.getElementById('projectName');
        try {
            const sessionProject = sessionStorage.getItem('currentProject');
            if (sessionProject) {
                const ctx = JSON.parse(sessionProject);
                if (projectNameEl) projectNameEl.textContent = ctx.projectName || 'No Project Assigned';
                return;
            }

            // Fallback: if projectId is present in URL we can't resolve name client-side reliably
            const urlParams = new URLSearchParams(window.location.search);
            const pid = urlParams.get('projectId');
            if (pid) {
                if (projectNameEl) projectNameEl.textContent = 'Project';
                return;
            }

            if (projectNameEl) projectNameEl.textContent = 'No Project Assigned';
        } catch (e) {
            console.error('Error loading project info:', e);
            if (projectNameEl) projectNameEl.textContent = 'Error Loading Project';
        }
    }

    // Popup management
    const popup = document.getElementById('addTaskPopup');
    const cancelBtn = document.getElementById('cancelAddTask');
    const form = document.getElementById('add-task-form');

    function openPopup() {
        if (!popup) return; // no-op when popup isn't present on the page
        popup.classList.add('open');
        const first = popup.querySelector('input, textarea, button');
        if (first) first.focus();
    }
    function closePopup() {
        if (!popup) return; // no-op when popup isn't present on the page
        popup.classList.remove('open');
    }

    // open when the manager Add button is clicked
    const addBtn = document.getElementById('addTaskButton');
    if (addBtn) {
        addBtn.addEventListener('click', function (e) { e.preventDefault(); if (form) form.reset(); cleanupEditState(); openPopup(); });
    }
    // cancel button
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () { cleanupEditState(); closePopup(); });
    }
    // close on ESC
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { cleanupEditState(); closePopup(); } });

    // Use BroadcastChannel (when available) + storage event to notify other pages
    const bc = ('BroadcastChannel' in window) ? new BroadcastChannel('teamboard') : null;
    const taskArea = document.querySelector('.main-content'); // unified main content container for tasks/projects
    let editingId = null; // currently editing task id (null when adding)

    // --- user helpers ---------------------------------------------------------
    function getCurrentUser() {
        try {
            const raw = sessionStorage.getItem('teamboard.user') || localStorage.getItem('teamboard.user');
            if (!raw) return null;
            return JSON.parse(raw);
        } catch (e) {
            return null;
        }
    }
    const currentUser = getCurrentUser();
    // Store per-user id in localStorage so it is stable across tabs in this browser/profile.
    let username = (currentUser && currentUser.username) ? currentUser.username : null;
    if (!username) {
        // try to reuse stable per-user id stored in localStorage
        let userId = localStorage.getItem('teamboard.userId');
        if (!userId) { userId = 'user-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 6); localStorage.setItem('teamboard.userId', userId); }
        username = userId;
    }

    function generateId() {
        return Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 8);
    }

    // Ensure all tasks have id so editing/deleting works on specified tasks
    function ensureTaskIds(arr) {
        return arr.map(t => ({ ...t, id: t.id || generateId() }));
    }

    //------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    // Team Management Integration
    
    // Get current project context (from URL params or server-rendered JS)
    function getCurrentProjectContext() {
        const urlParams = new URLSearchParams(window.location.search);
        const projectId = urlParams.get('projectId');
        if (projectId) return { projectId, source: 'url' };
        if (window.__CURRENT_PROJECT && window.__CURRENT_PROJECT.projectId) return { projectId: window.__CURRENT_PROJECT.projectId, projectName: window.__CURRENT_PROJECT.projectName, source: 'server' };
        return { projectId: null, projectName: null, source: 'default' };
    }

    function getCurrentTeamId() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('teamId');
    }
    

    // Show or hide the "no tasks" message based on current tasks
    function EmptyMsgDisplay() {
        const emptyMsg = document.getElementById('EmptyMsg') || document.getElementById('EmptyMsg-TeamBoard');
        if (!tasks || tasks.length === 0) {
            if (emptyMsg) emptyMsg.style.display = '';
            console.log('Empty message shown');
        } else {
            if (emptyMsg) emptyMsg.style.display = 'none';
            console.log('Empty message hidden');
        }
    }

    // Tasks API base
    const TASKS_API = '/TeamProjectManage/public/index.php/api/tasks';

    async function fetchTasksFromDatabase(teamId, projectId) {
        try {
            const url = teamId
                ? `${TASKS_API}?teamId=${encodeURIComponent(teamId)}`
                : (projectId ? `${TASKS_API}?projectId=${encodeURIComponent(projectId)}` : TASKS_API);
            const res = await fetch(url);
            if (!res.ok) return [];
            return await res.json();
        } catch (e) { console.warn('Failed to fetch tasks', e); return []; }
    }

    async function createTaskInDatabase(payload) {
        const res = await fetch(TASKS_API, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
        return res.ok ? await res.json() : null;
    }

    async function updateTaskInDatabase(payload) {
        const res = await fetch(`${TASKS_API}/update`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
        return res.ok ? await res.json() : null;
    }

    async function deleteTaskInDatabase(id) {
        const res = await fetch(`${TASKS_API}/delete`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
        return res.ok ? await res.json() : null;
    }

    // Create a task element
    function createTaskElement(task) {
        const d = document.createElement('details');
        if (task.id) d.dataset.id = task.id;
        const s = document.createElement('summary');
        const title = document.createElement('span'); title.className = 'task-title'; title.textContent = task.title || 'Untitled';
        const meta = document.createElement('span'); meta.className = 'info';
        const risk = document.createElement('span');
        const riskValue = task.risk || '';
        risk.className = riskValue ? `info-pill risk-${riskValue}` : 'info-pill';
        risk.textContent = riskValue ? riskValue.charAt(0).toUpperCase() + riskValue.slice(1) : '';
        const badge = document.createElement('span'); badge.className = 'badge ' + (task.status || 'status-todo');
        const statusLabel = (function (s) {
            if (!s) return 'To Do';
            if (s === 'status-done') return 'Done';
            if (s === 'status-review') return 'Marked for Review';
            return 'To Do';
        })(task.status);
        badge.textContent = statusLabel;
        const emp = document.createElement('span'); emp.className = 'info-pill'; emp.textContent = ((task.assignee_name || task.assignee) || '').trim();
        const date = document.createElement('span'); date.className = 'info-pill';
        const dueRaw = ((task.due_date || task.due) || '').toString().trim();
        let dueText = '';
        if (dueRaw) {
            const m = dueRaw.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            dueText = m ? (m[3] + '-' + m[2] + '-' + m[1]) : dueRaw;
        }
        date.textContent = dueText;

        // Edit button (manager only) and Mark-as-done button (everyone)
        let editBtn = null;
        // create markDoneBtn so can toggle done state
        let markDoneBtn = document.createElement('button');
        markDoneBtn.type = 'button';
        markDoneBtn.className = 'mark-done-button';
        if (task.status === 'status-done') {
            markDoneBtn.textContent = 'Unmark as Done';
            markDoneBtn.classList.add('is-done');
        } else {
            markDoneBtn.textContent = 'Mark as Done';
        }
        markDoneBtn.style.display = 'none'; // shown when details is opened
        markDoneBtn.addEventListener('click', function (e) { e.stopPropagation(); toggleTaskDone(task.id); });

        // create markForReview button when a task is high risk (only for employee page)
        let markReviewBtn = null;
        if (!form) { // only on employee page where they dont have a form to edit tasks
            markReviewBtn = document.createElement('button');
            markReviewBtn.type = 'button';
            markReviewBtn.className = 'mark-review-button';
            markReviewBtn.textContent = 'Mark for Review';
            markReviewBtn.style.display = 'none'; // shown when details is opened (and only for high-risk tasks)
            markReviewBtn.addEventListener('click', function (e) {
                e.stopPropagation(); // prevent outer details toggle
                const t = tasks.find(x => x.id === task.id); // find the task in the tasks array
                if (!t) return; // if task not found, no-op
                // only allow marking for review when the risk level is high
                if ((t.risk || '').toLowerCase() !== 'high') return;
                t.status = 'status-review';
                saveTasks(tasks);
                showAll();
            });
        }

        if (form) {
            editBtn = document.createElement('button');
            editBtn.type = 'button';
            editBtn.className = 'edit-task-button';
            editBtn.textContent = 'Edit';
            editBtn.style.display = 'none'; // shown when details is opened
            // e.stopPropagation avoids toggling details when clicking edit
            editBtn.addEventListener('click', function (e) { e.stopPropagation(); openEditTask(task.id); });
            // manager-only: Mark as Incomplete button (visible when task is in review)
            var markIncompleteBtn = document.createElement('button');
            markIncompleteBtn.type = 'button';
            markIncompleteBtn.className = 'mark-incomplete-button';
            markIncompleteBtn.textContent = 'Mark as Incomplete';
            markIncompleteBtn.style.display = 'none';
            markIncompleteBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const t = tasks.find(x => x.id === task.id);
                if (!t) return;
                // set back to todo (original state)
                t.status = 'status-todo';
                saveTasks(tasks);
                showAll();
            });
        }

        // place the info pills in the summary; buttons will be placed in the details body below
        meta.appendChild(badge);
        meta.appendChild(risk);
        meta.appendChild(emp);
        meta.appendChild(date);
        s.appendChild(title); s.appendChild(meta);
        const body = document.createElement('div'); body.className = 'details-body';
        const p = document.createElement('p'); p.textContent = task.description || '';

        // actions container (right aligned) below the description
        const actionsDiv = document.createElement('div');
        actionsDiv.className = 'details-actions';
        if (editBtn) actionsDiv.appendChild(editBtn);
        if (typeof markIncompleteBtn !== 'undefined' && markIncompleteBtn) actionsDiv.appendChild(markIncompleteBtn);
        // append mark-for-review button for high-risk tasks (employee pages)
        if (markReviewBtn) actionsDiv.appendChild(markReviewBtn);
        if (markDoneBtn) actionsDiv.appendChild(markDoneBtn);

        body.appendChild(p);
        body.appendChild(actionsDiv);
        d.appendChild(s); d.appendChild(body);

        // When the details toggles open, show the edit and mark-done buttons (if present)
        d.addEventListener('toggle', function () {
            if (!editBtn && !markDoneBtn && !markReviewBtn && typeof markIncompleteBtn === 'undefined') return;
            if (d.open) {
                if (editBtn) editBtn.style.display = '';
                // Manager view: show markDone always and show markIncomplete button when status is review
                if (form) {
                    if (markIncompleteBtn) markIncompleteBtn.style.display = (task.status === 'status-review') ? '' : 'none';
                    if (markDoneBtn) markDoneBtn.style.display = '';
                } else {
                    // Employee view: show mark-for-review for high-risk tasks
                    if (markReviewBtn) {
                        if ((task.risk || '').toLowerCase() === 'high' && task.status !== 'status-review') markReviewBtn.style.display = '';
                        else markReviewBtn.style.display = 'none';
                    }
                    // Employee should only be able to mark done for medium/low risk
                    if (markDoneBtn) {
                        const allowDone = ((task.risk || '').toLowerCase() !== 'high') && task.status !== 'status-review';
                        markDoneBtn.style.display = allowDone ? '' : 'none';
                    }
                }
            } else {
                if (editBtn) editBtn.style.display = 'none';
                if (typeof markIncompleteBtn !== 'undefined' && markIncompleteBtn) markIncompleteBtn.style.display = 'none';
                if (markReviewBtn) markReviewBtn.style.display = 'none';
                if (markDoneBtn) markDoneBtn.style.display = 'none';
            }
        });
        return d;
    }

    // initialise tasks: load from API
    let tasks = [];

    function normaliseLoadedTasks(arr) {
        // Ensure tasks use DD-MM-YYYY for stored/display dates.
        return arr.map(t => {
            const due = (t.due || '').trim();
            const m = due.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            const dueOut = m ? (m[3] + '-' + m[2] + '-' + m[1]) : due;
            return { ...t, due: dueOut };
        });
    }

    if (tasks === null) {
        // collect raw displayed values
        const seed = Array.from(document.querySelectorAll('.main-content > details')).map(function (detail) {
            const title = detail.querySelector('.task-title')?.textContent?.trim() || '';
            const description = detail.querySelector('.details-body p')?.textContent?.trim() || '';

            // read info pills: risk, assignee, due date
            const infoPills = detail.querySelectorAll('.info .info-pill');
            const risk = infoPills[0]?.textContent?.trim() || '';
            const assignee = infoPills[1]?.textContent?.trim() || '';
            const due = infoPills[2]?.textContent?.trim() || '';
            const badge = detail.querySelector('.info .badge');

            // determine status from badge class
            let status = 'status-todo';
            if (badge) {
                if (badge.classList.contains('status-done')) status = 'status-done';
                else if (badge.classList.contains('status-review')) status = 'status-review';
            }
            return { title, description, assignee, due, status, risk };
        });
        if (seed.length > 0) {
            // normalise dates to ISO so storage is consistent
            let normalised = normaliseLoadedTasks(seed);
            normalised = ensureTaskIds(normalised);
            tasks = normalised;
            // persist  tasks to server
            (async function persistSeed() {
                for (const t of tasks) {
                    await createTaskInDatabase({ title: t.title, description: t.description, due_date: t.due, assignee_name: t.assignee, risk: t.risk, status: t.status, projectId: t.projectId || null, teamId: getCurrentTeamId() || null });
                }
                tasks = await fetchTasksFromDatabase(getCurrentTeamId(), getCurrentProjectContext().projectId);
                showAll();
            })();
        } else {
            // no seeds found on this page
            tasks = [];
        }
    } else {
        // clear existing details to prevent duplicates
        document.querySelectorAll('.main-content > details').forEach(function (n) { n.remove(); });
    }

    // if tasks loaded, normalise to ensure ISO dates
    if (tasks) {
        tasks = normaliseLoadedTasks(tasks);
        tasks = ensureTaskIds(tasks);
    }

    // show tasks into the shared task area 
    function showAll() {
        // remove existing details to prevent duplicates
        (taskArea.querySelectorAll('details') || []).forEach(function (n) { n.remove(); });
        try {
            const context = getCurrentProjectContext();
            const currentProjectId = context && context.projectId ? context.projectId : null;
            const currentTeamId = getCurrentTeamId();
            
            // If tasks exist, filter by projectId when viewing a project page.
            const toRender = (tasks || []).filter(function (t) {
                if (currentTeamId) return t.team_id && t.team_id == currentTeamId;
                if (currentProjectId) return t.project_id && t.project_id == currentProjectId;
                return true;
            });
            toRender.forEach(function (t) { taskArea.appendChild(createTaskElement(t)); });
        } catch (err) {
            console.error('showAll error', err);
        }
    }

    // Initial load: fetch tasks from server then render
    (async function init() {
        const ctx = getCurrentProjectContext();
        tasks = await fetchTasksFromDatabase(getCurrentTeamId(), ctx.projectId);
        if (tasks) {
            tasks = normaliseLoadedTasks(tasks);
            tasks = ensureTaskIds(tasks);
        }
        showAll();
        // Load team information for team leader dashboard
        loadTeamInfo();
    })();

    // handle submit: create or update task via API
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const projectContext = getCurrentProjectContext();
            const payload = {
                title: form.title.value.trim(),
                description: form.description.value.trim(),
                due_date: form.due.value || null,
                assignee_name: form.assignee.value.trim() || null,
                risk: form.risk.value || null,
                status: 'status-todo',
                projectId: projectContext.projectId || null,
                teamId: getCurrentTeamId() || null
            };
            if (editingId) {
                await updateTaskInDatabase(Object.assign({ id: editingId }, payload));
                editingId = null;
            } else {
                await createTaskInDatabase(payload);
            }
            // refresh list from server
            tasks = await fetchTasksFromDatabase(getCurrentTeamId(), projectContext.projectId);
            showAll();
            form.reset();
            cleanupEditState();
            closePopup();
        });
    }

    function cleanupEditState() {
        editingId = null;
        // restore popup header and remove delete button if present
        const titleEl = document.getElementById('addTaskTitle');
        if (titleEl) titleEl.textContent = 'Add a new task';
        const del = document.getElementById('deleteTaskButton');
        if (del) del.remove();
        if (form) form.removeAttribute('data-editing');
    }

    function openEditTask(id) {
        if (!form || !popup) return; // only available on manager page
        const task = tasks.find(t => t.id === id);
        if (!task) return;
        editingId = id;
        form.title.value = task.title || '';
        form.description.value = task.description || '';
        // convert stored DD-MM-YYYY back to ISO for the date input
        // set due date (source may be due_date or due in different formats)
        const rawDue = (task.due_date || task.due) || '';
        form.due.value = (function (v) { 
            if (!v) return ''; 
            const m1 = v.match(/^(\d{4})-(\d{2})-(\d{2})$/); 
            if (m1) return m1[0]; 
            const m2 = v.match(/^(\d{2})-(\d{2})-(\d{4})$/); 
            return m2 ? (m2[3] + '-' + m2[2] + '-' + m2[1]) : v; })(rawDue) || '';
        form.assignee.value = (task.assignee_name || task.assignee) || '';
        // Set the risk level radio button
        if (task.risk) {
            const riskRadio = form.querySelector(`input[name="risk"][value="${task.risk}"]`);

            if (riskRadio) riskRadio.checked = true;
        }
        form.setAttribute('data-editing', id);
        const titleEl = document.getElementById('addTaskTitle');
        if (titleEl) titleEl.textContent = 'Edit task';

        // delete button in popup actions
        const actions = popup.querySelector('.popup-actions');
        if (actions) {
            let del = document.getElementById('deleteTaskButton');
            if (!del) {
                del = document.createElement('button');
                del.type = 'button';
                del.id = 'deleteTaskButton';
                del.className = 'delete-task-button';
                del.textContent = 'Delete';
                del.addEventListener('click', function () {
                    if (!confirm('Delete this task?')) return;

                    // delete via API and refresh
                        (async function () {
                            await deleteTaskInDatabase(id);
                            const ctx = getCurrentProjectContext();
                            tasks = await fetchTasksFromDatabase(getCurrentTeamId(), ctx.projectId);
                            console.log('Task deleted:', id);
                            showAll();
                            cleanupEditState();
                            closePopup();
                        })();
                });
                // insert delete button before Cancel button
                const cancel = actions.querySelector('#cancelAddTask');
                if (cancel) actions.insertBefore(del, cancel);
                else actions.appendChild(del);
            }
        }
        openPopup();
    }

    // Toggle task done status
    function toggleTaskDone(id) {
        (async function () {
            const task = tasks.find(t => t.id === id);
            if (!task) return;
            const newStatus = (task.status === 'status-done') ? 'status-todo' : 'status-done';
            await updateTaskInDatabase({ id: id, status: newStatus });
            const ctx = getCurrentProjectContext();
            tasks = await fetchTasksFromDatabase(getCurrentTeamId(), ctx.projectId);
            showAll();
        })();
    }

    // Listen for changes to localStorage from other tabs
    window.addEventListener('storage', function (e) {
        if (e.key !== tasksKey) return; // ignore other keys
        try {
            if (e.newValue === null) {
                // remote tab cleared the tasks
                tasks = [];
                showAll();


                return;
            }
            const updated = JSON.parse(e.newValue);
            if (!Array.isArray(updated)) {
                console.warn('Received non-array tasks from storage; ignoring:', updated);
                return;
            }
            tasks = normaliseLoadedTasks(updated);
            showAll();
            EmptyMsgDisplay();

        } catch (error) {
            console.error('Failed to update tasks from storage:', error);
        }
    });
});
