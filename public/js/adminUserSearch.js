const form = document.getElementById('adminUserSearchForm');
const searchBar = document.getElementById('adminUserSearchbar');
const userResultsContainer = document.getElementById('adminUserSearchResults');
const paginationContainer = document.getElementById('userPaginationContainer');
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

form.addEventListener('submit', function(e){
  e.preventDefault();
  const usersToInclude = document.querySelector('input[name="usersToInclude"]:checked').value;

  handleUserSearch(usersToInclude)
  
});

async function handleUserSearch(UsersToInclude = 'Normal', page=1) {
  fetchUsers(UsersToInclude, page)
    .then(users => {
      writeUsers(users.users);
      orderPaginationContainer.innerHTML = users.pagination;

      handleUserPagination();
    })
    .catch(error => {
      console.error('Error handling orders:', error);
    });
}


async function fetchUsers(usersToInclude, page=1) {
  try {
    const data = new FormData();
        data.append('usersToInclude', usersToInclude);
        data.append('page',page)
        data.append('query',searchBar.value)
    const response = await fetch(`/userSearch`, {
          method:'POST',
          headers: {
            'X-CSRF-Token': ordercsrfToken
          },
          body: data,
    });
    return await response.json();
  }catch (e){
    console.error('Error fetching users results:', error);
  }
}

async function writeUsers(users) {
  userResultsContainer.innerHTML = '';
  if (!users || users.length === 0) {
    const noUserMessage = document.createElement('p');
    noUserMessage.textContent = `No user found for: ${searchBar.value}.`;
    userResultsContainer.appendChild(noUserMessage);
    return;
  }
          
  users.forEach(user => {
    const userCard = document.createElement('article');
    userCard.setAttribute('data-id', user.id);
    userCard.classList.add('userCard');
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
    promoteUserForm.appendChild(promoteUserButton)
    // Ban User Button
    const banUserForm = document.createElement('form');
    banUserForm.method = 'POST';
    banUserForm.action = 'banUser';
    banUserForm.classList.add('ban-user-form')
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
    userResultsContainer.appendChild(userCard);
    });

    handleBlock();
    handlePromote();
    handleBan();
  }

function handleUserPagination(){
  document.querySelectorAll('#orderPaginationContainer .pacge-link').forEach(link => {
      link.addEventListener('click', function(event) {
          event.preventDefault(); // Prevent default link click behavior

          const usersToInclude = document.querySelector('input[name="usersToInclude"]:checked').value;

          if (this.textContent !== '...')
          {
            const page = new URL(this.href).searchParams.get("page"); // Get the page number from the data-page attribute
            handleUserSearch(usersToInclude, page); // Call function to fetch orders for the selected page
          }
      });
  });
  }

    function handleBlock(){
      const blockButtons = document.querySelectorAll('.block-user-btn');
      
      blockButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            
            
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
            e.preventDefault();
                        
            let confirmBan;
              confirmBan = confirm(`Are you sure you want to ban the user? THIS ACTION CANNOT BE REVERTED`);

            if (confirmBan) {
                const banForm = button.closest('.ban-user-form');
                const csrfToken  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;
                        banForm.appendChild(csrfInput);
                banForm.submit();
            }
        });
    });
    }