<section id="manageUsersWrapper" class="adminBodyOption" hidden>
    @push('scripts')
    <script src="{{ asset('js/adminUserSearch.js') }}" defer></script>
    @endpush
    <div class="searchUser border-box">
        <h3>Users:</h3>
        <form action="" method="" class="search-form" id="adminUserSearchForm">
            @csrf
            <input name="query" id="adminUserSearchbar" type="text" placeholder="Enter username or email">
            <div class="disp-flex-gap-2 ">
                <button type="submit">Search</button>
                <span> <input type="radio" name="usersToInclude" value="Normal" checked>Normal</span>
                <span> <input type="radio" name="usersToInclude" value="All">All</span>
                <span> <input type="radio" name="usersToInclude" value="Blocked" >Blocked</span>
            </div>
        </form>
        <section id="adminUserSearchResults"></section>
        <div id="userPaginationContainer" class="mrgLeft2"></div>
    </div>
</section>