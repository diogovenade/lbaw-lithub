document.addEventListener('DOMContentLoaded', function () {

    function changeSelected(selectedTab){
        // Get all tab headers
        var allHeaders = document.querySelectorAll('.adminHeaderOptions');
        var allSections = document.querySelectorAll('.adminBodyOption');

        // Hide all sections
        allSections.forEach(function(section) {
            section.setAttribute("hidden", true);
        });

        // Remove the 'selected' class from all tabs
        allHeaders.forEach(function(header) {
            header.removeAttribute('selected');
        });

        // Show the section associated with the selected tab
        document.getElementById("manage" + selectedTab + "Wrapper").removeAttribute("hidden");
        
        // Add the 'selected' class to the clicked tab
        document.getElementById("manage" + selectedTab + "Header").setAttribute('selected', true);
    }
    // Add event listeners for each tab
    document.getElementById("manageUsersHeader").addEventListener('click', function() {
        changeSelected('Users');
    });

    document.getElementById("manageBooksHeader").addEventListener('click', function() {
        changeSelected('Books');
    });

    document.getElementById("manageOrdersHeader").addEventListener('click', function() {
        changeSelected('Orders');
    });


});