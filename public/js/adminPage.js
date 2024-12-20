document.addEventListener('DOMContentLoaded', function () {

    function changeSelected(selectedTab){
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

        document.getElementById("manage" + selectedTab + "Wrapper").removeAttribute("hidden");
        
        // Add the 'selected' class to the clicked tab
        document.getElementById("manage" + selectedTab + "Header").setAttribute('selected', true);
    }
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