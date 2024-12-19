    const form = document.getElementById('adminUserSearchForm');
    const searchBar = document.getElementById('adminUserSearchbar');
    const userResultsContainer = document.getElementById('adminUserSearchResults');
    let usersToInclude = document.querySelector('input[name="usersToInclude"]:checked').value;
    const paginationContainer = document.getElementById('userPaginationContainer');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    async function fetchUsers(page=1) {
        try {

            const query = new URLSearchParams({
                page,
                query: searchBar.value,
                usersToInclude: usersToInclude
            }).toString();
            const response = await fetch(`/userSearch?${query}`, {
              method:'GET' ,
            });
            const data = await response.json();

            // Render users
            if (data.data.length) {
              // Clear the container
              userResultsContainer.innerHTML = '';
          
              data.data.forEach(user => {
                  // Create the main article element
                  const userCard = document.createElement('article');
                  userCard.setAttribute('data-id', user.id);
                  userCard.classList.add('userCard');
          
                  // Create the user info container
                  const userInfo = document.createElement('div');
                  userInfo.classList.add('userInfo');
          
                  const userName = document.createElement('p');
                  userName.textContent = user.name;
          
                  const userEmail = document.createElement('p');
                  userEmail.textContent = user.email;
          
                  userInfo.appendChild(userName);
                  userInfo.appendChild(userEmail);
          
                  // Create the action buttons container
                  const actionSection = document.createElement('section');
                  actionSection.classList.add('disp-flex-gap-2');
          
                  // Active Orders Button
                  const activeOrdersLink = document.createElement('a');
                  activeOrdersLink.href = `/active-orders/${user.id}`;
                  const activeOrdersButton = document.createElement('button');
                  activeOrdersButton.textContent = 'Active Orders';
                  activeOrdersLink.appendChild(activeOrdersButton);
          
                  // Block User Form
                  const blockUserForm = document.createElement('form');
                  blockUserForm.method = 'POST';
                  blockUserForm.action = 'toggleBlockUser';
                  blockUserForm.classList.add('block-user-form');
          
                  const userIdInput = document.createElement('input');
                  userIdInput.type = 'hidden';
                  userIdInput.name = 'user_id';
                  userIdInput.value = user.id;
                  const blockUserButton = document.createElement('button');
                  blockUserButton.type = 'button';
                  blockUserButton.classList.add('block-user-btn');
                  if (user.is_blocked){
                    blockUserButton.textContent = 'Unblock User';
                  }else{
                    blockUserButton.textContent = 'Block User';
                  }
          
                  blockUserForm.appendChild(userIdInput);
                  blockUserForm.appendChild(blockUserButton);
          

                  // Promote User Form
                  const promoteUserForm = document.createElement('form');
                  promoteUserForm.method = 'POST';
                  promoteUserForm.action = 'togglePromoteUser';
                  promoteUserForm.classList.add('promote-user-form');
          
                  const promoteUserButton = document.createElement('button');
                  promoteUserButton.type = 'button';
                  promoteUserButton.classList.add('promote-user-btn');
                  if (user.is_admin){
                    promoteUserButton.textContent = 'Remove Admin';
                  }else{
                    promoteUserButton.textContent = 'Promote to Admin';
                  }
          
                  promoteUserForm.appendChild(userIdInput.cloneNode());
                  promoteUserForm.appendChild(promoteUserButton);


                  // Ban User Button
                  const banUserForm = document.createElement('form');
                  banUserForm.method = 'POST';
                  banUserForm.action = 'banUser';
                  banUserForm.classList.add('ban-user-form');

                  const banUserButton = document.createElement('button');
                  banUserButton.type = 'button';
                  banUserButton.classList.add('ban-user-btn');
                  banUserButton.textContent = 'Ban User';
                  banUserForm.appendChild(userIdInput.cloneNode());
                  banUserForm.appendChild(banUserButton);
          
                  // Append all actions to the action section
                  actionSection.appendChild(activeOrdersLink);
                  actionSection.appendChild(blockUserForm);
                  actionSection.appendChild(promoteUserForm);
                  actionSection.appendChild(banUserForm);
          
                  // Assemble the user card
                  userCard.appendChild(userInfo);
                  userCard.appendChild(actionSection);
          
                  // Append the user card to the container
                  userResultsContainer.appendChild(userCard);
              });
            } else {
                // No users found
                userResultsContainer.innerHTML = '';
                const noUserMessage = document.createElement('p');
                noUserMessage.textContent = 'No user found.';
                userResultsContainer.appendChild(noUserMessage);
            }
        handleBlock();
        handlePromote();
        handleBan();
        if (data.pagination && data.pagination.last_page !== 1) {
          const { current_page, last_page } = data.pagination;
        
          // Helper function to generate pagination buttons
          const createPageLink = (page, text = null) => `
            <a href="?page=${page}" class="${page === current_page ? 'active' : ''}">
              ${text || page}
            </a>`;
        
          let paginationHTML = '';
        
          // Always include the first page
          if (current_page > 3) {
            paginationHTML += createPageLink(1);
            if (current_page > 4) paginationHTML += `<span class="ellipsis">...</span>`;
          }
        
          // Add current, previous, and next page links
          for (let page = Math.max(1, current_page - 2); page <= Math.min(last_page, current_page + 2); page++) {
            paginationHTML += createPageLink(page);
          }
        
          // Always include the last page
          if (current_page < last_page - 2) {
            if (current_page < last_page - 3) paginationHTML += `<span class="ellipsis">...</span>`;
            paginationHTML += createPageLink(last_page);
          }
        
          // Set the HTML for the pagination container
          paginationContainer.innerHTML = paginationHTML;
        
          // Add click event listeners to pagination links
          paginationContainer.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function (e) {
              e.preventDefault();
              const url = new URL(this.href, window.location.origin); // Resolve relative URLs
              const newPage = parseInt(url.searchParams.get('page'), 10);
              fetchUsers(newPage);
            });
          });
        } else {
          paginationContainer.innerHTML = ''; // Clear the pagination if no data
        }
        
          } catch (e) {
            console.error('Error fetching user:', e);
          }
    }

    function handleBlock(){
      const blockButtons = document.querySelectorAll('.block-user-btn');
      
      blockButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // Prevent the default action of the button (form submission)
            
            
            // Ask for user confirmation before blocking
            let confirmBlock;
            if (button.textContent === 'Block User'){
              confirmBlock = confirm(`Are you sure you want to block the user?`);
            }else{
              confirmBlock = confirm(`Are you sure you want to unblock the user?`);
            }

            if (confirmBlock) {
                const blockForm = button.closest('.block-user-form');
                const csrfToken  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                blockForm.appendChild(csrfInput);

                blockForm.submit();
            }
        });
    });
    }

    function handlePromote() {
      const promoteButtons = document.querySelectorAll('.promote-user-btn');

      promoteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            
            let confirmPromote;
            if (button.textContent === 'Promote to Admin'){
              confirmPromote = confirm(`Are you sure you want to promote the user to admin?`);
            }else{
              confirmPromote = confirm(`Are you sure you want remove admin status from the user?`);
            }

            if (confirmPromote) {
                const promoteForm = button.closest('.promote-user-form');
                const csrfToken  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;
                        promoteForm.appendChild(csrfInput);

                promoteForm.submit();
            }
        });
    });
    }

    function handleBan(){
      const banButtons = document.querySelectorAll('.ban-user-btn');

    banButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // Prevent the default action of the button (form submission)
            
            
            // Ask for user confirmation before blocking
            let confirmBan;
              confirmBan = confirm(`Are you sure you want to ban the user? THIS ACTION CANNOT BE REVERTED`);

            if (confirmBan) {
                // Find the form associated with this block action
                const banForm = button.closest('.ban-user-form');
                const csrfToken  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;
                        banForm.appendChild(csrfInput);

                // Submit the form to block the user
                banForm.submit();
            }
        });
    });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default form submission behavior
    
        usersToInclude = document.querySelector('input[name="usersToInclude"]:checked').value;
    
        // Fetch user starting from page 1
        fetchUsers(1);
    });