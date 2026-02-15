/*let topics1 = [
  {
    "id": 1,
    "title": "Team Project",
    "content": "Important prototype information",
    "category": "Software"
  },
  {
    "id": 2,
    "title": "Software 1",
    "content": "Test",
    "category": "Software"
  },
  {
    "id": 3,
    "title": "Hardware 1",
    "content": "Test",
    "category": "Hardware"
  },
  {
    "id": 4,
    "title": "Admin 1",
    "content": "Test",
    "category": "Admin"
  },
  {
    "id": 5,
    "title": "Tech 1",
    "content": "Test",
    "category": "Technical"
  }
];

let categories = [
  { id: 1, title: "Development" },
  { id: 2, title: "IT Support" },
  { id: 3, title: "Operations" },
  { id: 4, title: "General" }
];
*/

let discussions = JSON.parse(document.getElementById("discussions-json").textContent);

/*let discussions = [
  {
    id: 1,
    title: "Async Function Error in API Call",
    description: "My API request keeps returning undefined even though the response looks fine.",
    views: 18,
    timeAgo: "20 min ago",
    comments: 2,
    commentsList: [
      { user: "Sarah Smith", text: "Make sure you're awaiting the fetch call properly." },
      { user: "Mike Chen", text: "Check if you're returning the parsed JSON from the function." }
    ],
    avatar: "https://ui-avatars.com/api/?name=John+Doe&background=4f46e5&color=fff",
    category: "Development",
    delete: false,
    edit: false
  },
  {
    id: 2,
    title: "React Component Not Re-rendering",
    description: "State updates but the UI doesn’t reflect the changes.",
    views: 31,
    timeAgo: "1 hour ago",
    comments: 3,
    commentsList: [
      { user: "Emma Davis", text: "Are you mutating state directly?" },
      { user: "Mike Chen", text: "Try using the functional form of setState." },
      { user: "Alex Johnson", text: "Also check your dependency arrays." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Sarah+Smith&background=10b981&color=fff",
    category: "Development",
    delete: false,
    edit: false
  },
  {
    id: 3,
    title: "Code Review Guidelines",
    description: "What standards should we follow during pull request reviews?",
    views: 22,
    timeAgo: "2 hours ago",
    comments: 1,
    commentsList: [
      { user: "Emma Davis", text: "We should focus on readability, testing, and edge cases." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Mike+Chen&background=f59e0b&color=fff",
    category: "Development",
    delete: false,
    edit: false
  },

  {
    id: 4,
    title: "Printer Not Connecting to Network",
    description: "The office printer shows offline for everyone.",
    views: 27,
    timeAgo: "3 hours ago",
    comments: 2,
    commentsList: [
      { user: "IT Team", text: "Please restart the printer and reconnect to Wi-Fi." },
      { user: "Alex Johnson", text: "This usually happens after network maintenance." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Emma+Davis&background=dc2626&color=fff",
    category: "IT Support",
    delete: false,
    edit: false
  },
  {
    id: 5,
    title: "Password Reset Issue",
    description: "I’m unable to reset my account password using the portal.",
    views: 40,
    timeAgo: "4 hours ago",
    comments: 3,
    commentsList: [
      { user: "IT Team", text: "Check your spam folder for the reset email." },
      { user: "Sarah Smith", text: "The link expires after 15 minutes." },
      { user: "IT Team", text: "We’ve manually reset your access." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Alex+Johnson&background=7c3aed&color=fff",
    category: "IT Support",
    delete: false,
    edit: false
  },
  {
    id: 6,
    title: "VPN Connection Drops",
    description: "VPN disconnects every few minutes when working remotely.",
    views: 19,
    timeAgo: "6 hours ago",
    comments: 1,
    commentsList: [
      { user: "IT Team", text: "We’re investigating a known issue with the VPN provider." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Mike+Chen&background=0ea5e9&color=fff",
    category: "IT Support",
    delete: false,
    edit: false
  },
  {
    id: 7,
    title: "Sprint Review Schedule",
    description: "Can someone confirm the date and time for the sprint review?",
    views: 45,
    timeAgo: "5 hours ago",
    comments: 2,
    commentsList: [
      { user: "Emma Davis", text: "Sprint review is Friday at 3 PM." },
      { user: "Alex Johnson", text: "Calendar invite has been updated." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Sarah+Smith&background=22c55e&color=fff",
    category: "Operations",
    delete: false,
    edit: false
  },
  {
    id: 8,
    title: "Onboarding Process Improvements",
    description: "New hires are taking too long to get system access.",
    views: 29,
    timeAgo: "8 hours ago",
    comments: 2,
    commentsList: [
      { user: "Mike Chen", text: "We should automate account provisioning." },
      { user: "Emma Davis", text: "Agreed, this is slowing down productivity." }
    ],
    avatar: "https://ui-avatars.com/api/?name=John+Doe&background=84cc16&color=fff",
    category: "Operations",
    delete: false,
    edit: false
  },
  {
    id: 9,
    title: "Meeting Room Booking Conflicts",
    description: "Rooms are getting double-booked frequently.",
    views: 16,
    timeAgo: "9 hours ago",
    comments: 1,
    commentsList: [
      { user: "Operations Team", text: "We’re reviewing the booking system rules." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Emma+Davis&background=f97316&color=fff",
    category: "Operations",
    delete: false,
    edit: false
  },
  {
    id: 10,
    title: "Office Holiday Schedule",
    description: "When is the office closed during the holidays?",
    views: 50,
    timeAgo: "10 hours ago",
    comments: 2,
    commentsList: [
      { user: "HR", text: "The full schedule is available on the intranet." },
      { user: "Sarah Smith", text: "Thanks for sharing!" }
    ],
    avatar: "https://ui-avatars.com/api/?name=Alex+Johnson&background=6366f1&color=fff",
    category: "General",
    delete: false,
    edit: false
  },
  {
    id: 11,
    title: "Company Social Event Ideas",
    description: "Any suggestions for the next team social?",
    views: 21,
    timeAgo: "12 hours ago",
    comments: 3,
    commentsList: [
      { user: "Mike Chen", text: "Bowling night could be fun." },
      { user: "Emma Davis", text: "Maybe an escape room?" },
      { user: "John Doe", text: "Outdoor activities if the weather allows." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Mike+Chen&background=ec4899&color=fff",
    category: "General",
    delete: false,
    edit: false
  },
  {
    id: 12,
    title: "Internal Newsletter Feedback",
    description: "Thoughts on the latest company newsletter?",
    views: 14,
    timeAgo: "1 day ago",
    comments: 1,
    commentsList: [
      { user: "Sarah Smith", text: "I liked the project highlights section." }
    ],
    avatar: "https://ui-avatars.com/api/?name=Emma+Davis&background=14b8a6&color=fff",
    category: "General",
    delete: false,
    edit: false
  }
];
*/
  
  let selectedId = null;               //tracks which discussion is currently selected for viewing, commenting or deleting
  let activeCategory = "all";                                       
  
 
  const discussionContainer = document.getElementById("discussion-container");
  const searchInput = document.getElementById("search");
  const topicText = document.getElementById("topic");
  
  const createModal = document.getElementById("create-modal");
  const newTitleInput = document.getElementById("newTitle");
  const newDescriptionInput = document.getElementById("newDescription");                      //initalise variables
  const submitCreateBtn = document.getElementById("submitDiscussion");
  const cancelCreateBtn = document.getElementById("cancelCreate");
  const createButton = document.getElementById("create");
  
  const deleteModal = document.getElementById("delete-modal");
  const confirmDeleteBtn = document.getElementById("confirmDelete");
  const cancelDeleteBtn = document.getElementById("cancelDelete");

  const editModal = document.getElementById("edit-modal");
  const confirmEditBtn = document.getElementById("confirmEdit");
  const cancelEditBtn = document.getElementById("cancelEdit");
  const editTitleInput = document.getElementById("editTitle");
  const editDescriptionInput = document.getElementById("editDescription");

  
  const discussionSection = document.querySelector(".discussion-section");
  const discussionView = document.getElementById("discussion-view");
  const discussionTitle = document.getElementById("discussion-title");
  const discussionDescription = document.getElementById("discussion-description");
  const discussionComments = document.getElementById("discussion-comments");
  const newCommentInput = document.getElementById("new-comment");
  const submitCommentBtn = document.getElementById("submit-comment");
  const closeViewBtn = document.getElementById("close-view");

  console.log("script loaded", {
  submitCreateBtn: !!submitCreateBtn,
  createButton: !!createButton,
  categories: !!document.getElementById("categories")
  });

  
  async function viewCard(d) {                                   //a function that allows the user to view a card by clicking on it
	  discussionTitle.textContent = d.title;
	  discussionDescription.textContent = d.description; //grab the value of the text and set it equal to the discussion title and discussion description
	  
	  discussionComments.innerHTML = ""; 
    async function loadcommentsForPosts(d){
      const formData = new FormData();
      formData.append("action", "get_comments");
      formData.append("post_id", d.id);
      console.log("Fetching comments from:", `${window.APP_BASE}/discussionhandler.php`, "post", d.id);
      const result = await fetch("/TeamProjectManage/public/index.php/discussion/handler", {method: "POST", body: formData});
      const data = await result.json();
      if(data.ok){
        d.commentsList = data.comments;
      }
      else{
        d.commentsList = [];
      }
    }
    await loadcommentsForPosts(d);            //clear any old comments that were previously displayed, start with a blank state
	  if(!d.commentsList) d.commentsList = [];       //check if the discussion doesn't have a commentList array, create an empty one. Prevents errors if commentsList is missing or undefined        
	  d.commentsList.forEach(c => {                  //loop through each comment in the commentList array, for each comment c we create a new paragraph p and add the paragraph to the discussionComments container
      const row = document.createElement("div");
      row.className = "d-flex justfiy-content-between align-items-start gap-2 mb-2";
      row.dataset.commentId = c.id;
      row.innerHTML = `
      <div class = "flex-grow-1">${c.user}: ${c.text}</div>
      <div class = "d-flex gap-2">
      <button type = "button" class = "btn btn-sm btn-outline-primary edit-comment">Edit</button>
      <button type = "button" class = "btn btn-sm btn-outline-danger delete-comment">Delete</button>
      </div>
      `;
      row.querySelector(".edit-comment").addEventListener("click", (e) => {
        e.stopPropagation();
      });
      row.querySelector(".delete-comment").addEventListener("click", (e) => {
        e.stopPropagation();
      });
      discussionComments.appendChild(row);
      const p = document.createElement("p");
      p.textContent = `${c.user}: ${c.text}`;
      discussionComments.appendChild(p);
  });

  discussionContainer.style.display = "none";
  discussionSection.style.display = "none";
  discussionView.style.display = "block";               //display the discussion view as a modal overlay
  }
  
  submitCommentBtn.addEventListener("click", async () => {                                  //when the user clicks the submit comment button
	  if(newCommentInput.value.trim() && selectedId != null) {  
      const content = newCommentInput.value;                      //check if the comment input has text and a discussion is selected
		  const post = discussions.find(d => d.id === selectedId); 
      if(!post) return;
      const formData = new FormData(); 
      formData.append("action", "add_comment");
      formData.append("post_id", selectedId);
      formData.append("comment_content", content);   
      const result = await fetch("/TeamProjectManage/public/index.php/discussion/handler", {method: "POST", body: formData});   
      const data = await result.json();
      if(!data.ok) return;
		  post.commentsList.push({id: data.comment_id, user: "You", text: content});       //add the new comment to the commentsList array with user "You"
		  post.comments += 1;                                                        //increment the comment count by 1
		  const p = document.createElement("p");                                     //create a new paragraph element for the comment
		  p.textContent = `You: ${content}`;                          //set the text content to show "You: comment text"
		  discussionComments.appendChild(p);                                         //add the new comment to the discussion view immediately
		  
		  newCommentInput.value="";                                                  //clear the comment input field
		  discussionComments.scrollTop = discussionComments.scrollHeight;            //scroll to the bottom to show the new comment
		  renderDiscussions(searchInput.value);                                      //re-render discussions to update the comment count on the card
	  }
  });
  
  closeViewBtn.addEventListener("click",() => {           //when the user clicks the close button
	  discussionView.style.display = "none";                //hide the discussion view modal
    discussionContainer.style.display = "block"; 
    discussionSection.style.display = "block";         
  });
  
  function renderDiscussions(filter = "") {                                       //render all discussion cards, filter is empty by default
    discussionContainer.innerHTML = "";                                           //clear the container before rendering new cards
  
    const filtered = discussions.filter(d => {
      const matchesSearch =
        d.title.toLowerCase().includes(filter.toLowerCase()) ||
        d.description.toLowerCase().includes(filter.toLowerCase());
   
      const matchesCategory =
        activeCategory === "all" || d.category === activeCategory;

      return matchesSearch && matchesCategory;
});
  
    topicText.textContent = filter ? `Showing results for: ${filter}` : "All Posts";    //update the header text based on whether there's a filter applied
  
    filtered.forEach(d => {                                                       //loop through each filtered discussion
      const card = document.createElement("div");                                 //create a new div element for the discussion card
      card.className = "forum-card d-flex align-items-start gap-3";               //add bootstrap classes for styling
  
      card.innerHTML = `                                                          
        <img src="${d.avatar}" alt="avatar" class="avatar-image">
        <div class="card-content flex-grow-1">
          <h5 class="card-title">${d.title}</h5>
          <p class="card-description text-muted">${d.description}</p>
          <div class="card-meta d-flex justify-content-between text-muted small">
            <span><i class="far fa-clock me-1"></i>${d.timeAgo}</span>
          </div>
          <div class="card-actions d-flex gap-2 mt-2">
            <i class="far fa-comment comment-icon" title="Comment" style="font-size: 18px;"></i>
            ${d.delete ? `<i class="far fa-trash-alt delete-icon" data-id="${d.id}" title="Delete" style="font-size: 18px; color: #dc2626;"></i>` : ""}
            ${d.edit ? `<i class="far fa-edit edit-icon" data-id="${d.id}" title="Edit" style="font-size: 18px;"></i>` : ""}
          </div>
        </div>
        <div class="comment-count bg-light rounded">
          <span class="fw-bold">${d.comments}</span>
        </div>
      `;                                                                          //populate the card with HTML including avatar, title, description, metadata, and actions. Only show delete icon if d.delete is true
  
      
      const deleteIcon = card.querySelector(".delete-icon");                      //find the delete icon in the card
      if (deleteIcon) {                                                           //if the delete icon exists (user created posts only)
        deleteIcon.addEventListener("click", () => {                              //add click event to the delete icon
          selectedId = d.id;                                                      //set the selected discussion id
          deleteModal.style.display = "flex";                                     //show the delete confirmation modal
        });
      }

      const editIcon = card.querySelector(".edit-icon"); //select edit button for this specific discussion card
      if (editIcon) {                                    //prevents errors on cards without edit permission
        editIcon.addEventListener("click", (e) => {      
          e.stopPropagation();                           //prevents opening the discussion when clicking edit
          selectedId = d.id;

          editTitleInput.value = d.title;                 //grab the existing title so the user can edit it instead of starting from blank
          editDescriptionInput.value = d.description;     //grab the existing description for editing

          editModal.style.display = "flex";                //display the edit modal on top of the page
      });
    }

	  
	  const commentIcon = card.querySelector(".comment-icon");                    //find the comment icon in the card
      if (commentIcon) {                                                          //if the comment icon exists
        commentIcon.addEventListener("click", (e) => {                            //add click event to the comment icon
          e.stopPropagation();                                                    //prevent the card click event from firing
          selectedId = d.id;                                                      //set the selected discussion id
          viewCard(d);                                                            //open the discussion view modal
        });
      }
	  
	  card.addEventListener("click", (e) => {                                     //add click event to the entire card
	  if(!e.target.classList.contains("delete-icon") && !e.target.classList.contains("comment-icon") && !e.target.classList.contains("edit-icon")) {    //check if the click wasn't on the delete or comment icon
		  selectedId = d.id;                                                      //set the selected discussion id
		  viewCard(d);                                                            //open the discussion view modal
	  }
  });
  
      discussionContainer.appendChild(card);                                      //add the completed card to the discussion container
    });
  }
  
  
  searchInput.addEventListener("input", () => renderDiscussions(searchInput.value));    //when the user types in the search box, filter and re-render discussions
  
  
  createButton.addEventListener("click", () => (createModal.style.display = "flex"));   //when the user clicks create button, show the create modal
  
  
  cancelCreateBtn.addEventListener("click", () => {                              //when the user clicks cancel in the create modal
    createModal.style.display = "none";                                          //hide the create modal
    newTitleInput.value = "";                                                    //clear the title input field
    newDescriptionInput.value = "";                                              //clear the description input field
  });
  
  
  submitCreateBtn.addEventListener("click", async (e) => {                              //when the user clicks the create button in the modal
    e.preventDefault();
    console.log("SUBMIT CREATE CLICKED");
    if (newTitleInput.value.trim() && newDescriptionInput.value.trim()) {        //check if both title and description have content
      const select = document.getElementById("categories");  
      const topicId = select.value;
      console.log("topicId:", topicId, "title:", newTitleInput.value, "desc:", newDescriptionInput.value);
      if(!topicId) return;
      const category = select.selectedOptions[0].text;             //grab the value of categories when a user selects
      console.log(category)                                                      //debug to see if the value is correctly obtained
      const formData = new FormData();
      formData.append("action", "create_post");
      formData.append("title", newTitleInput.value);
      formData.append("description", newDescriptionInput.value);
      formData.append("topic_id", document.getElementById("categories").value);
      console.log("ABOUT TO FETCH create_post", `${window.APP_BASE}/discussionhandler.php`);
      const result = await fetch("/TeamProjectManage/public/index.php/discussion/handler", {method: "POST", body: formData, credentials: "include"});
      console.log("FETCH RETURNED", result.status);
      const data = await result.json();
      if(!data.ok) return;
      const newDiscussion = {                                                    //create a new discussion object
        id: data.post_id,                                              //assign a unique id based on array length
        title: newTitleInput.value,                                              //use the title input value
        description: newDescriptionInput.value,                                  //use the description input value                                                              
        timeAgo: data.post_date,                                                     //set timestamp to "Just now"
        comments: 0,                                                             //start with 0 comments
		commentsList: [],                                                        //initialize empty comments list
        avatar: "https://ui-avatars.com/api/?name=You&background=4f46e5&color=fff", //generate avatar with "You" as the name 
        category: category,                                                      //category object to match the parsed category value    
        delete: true, 
        edit: true                                                            //allow deletion for user-created posts
      };
      discussions.unshift(newDiscussion);                                        //add the new discussion to the beginning of the array
      createModal.style.display = "none";                                        //hide the create modal
      newTitleInput.value = "";                                                  //clear the title input field
      newDescriptionInput.value = "";                                            //clear the description input field
      renderDiscussions(searchInput.value);                                       //re-render discussions to show the new post
      console.log(newDiscussion);                                                 //debugging to see if it renders the correct selected category
    }
  });
  
  
  cancelDeleteBtn.addEventListener("click", () => (deleteModal.style.display = "none"));    //when the user clicks cancel in the delete modal, hide the modal
  
  cancelEditBtn.addEventListener("click", () => (editModal.style.display = "none"));
  
  confirmDeleteBtn.addEventListener("click", async () => {  
    const formData = new FormData();
    formData.append("action", "delete_post");
    formData.append("post_id", selectedId);
    const result = await fetch("/TeamProjectManage/public/index.php/discussion/handler", {method: "POST", body: formData});
    const data = await result.json();
    if(!data.ok) return;
    discussions = discussions.filter(d => d.id !== selectedId);                  //remove the selected discussion from the array
    deleteModal.style.display = "none";                                          //hide the delete modal
    renderDiscussions(searchInput.value);                                        //re-render discussions to reflect the deletion
  });

  confirmEditBtn.addEventListener("click", async () => {
  const discussion = discussions.find(d => d.id === selectedId);  // find the discussion the user is currently editing using the stored selectedId
  if (!discussion) return;                                        // safety check: if for some reason the discussion doesn't exist, stop the function

  const formData = new FormData();
  formData.append("action", "edit_post");
  formData.append("post_id", selectedId);
  formData.append("title", editTitleInput.value);
  formData.append("description", editDescriptionInput.value);
  const result = await fetch("/TeamProjectManage/public/index.php/discussion/handler", {method: "POST", body: formData});
  const data = await result.json();
  if(!data.ok) return;
  discussion.title = editTitleInput.value;                        // update the discussion object with the new values entered by the user
  discussion.description = editDescriptionInput.value;

  editModal.style.display = "none";                              // close the edit modal after saving the changes
  renderDiscussions(searchInput.value);                          // re-render the discussions so the updated title/description appear on the card
  }); 


const cats = document.querySelectorAll(".catbar .cat");
const topics = document.querySelectorAll(".topic");

cats.forEach(btn => {
  btn.addEventListener("click", () => {

    // highlight clicked button
    cats.forEach(b => b.classList.remove("active"));
    btn.classList.add("active");

    // set selected category
    activeCategory = btn.dataset.cat;

    // re-render discussions using the category filter
    renderDiscussions(searchInput.value);
  });
});

 

const bar = document.querySelector(".catbar");
document.querySelector(".scroll-btn.left")
  .addEventListener("click", () => bar.scrollBy({ left: -200, behavior: "smooth" }));
document.querySelector(".scroll-btn.right")
  .addEventListener("click", () => bar.scrollBy({ left: 200, behavior: "smooth" }));

		  
  renderDiscussions();                                                           //initial render of all discussions when the page loads