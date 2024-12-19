<section id="manageUsersWrapper" class="adminBodyOption" hidden>
    @push('scripts')
    <script src="{{ asset('js/adminUserSearch.js') }}" defer></script>
    @endpush
    <div class="searchUser border-box">
        <h3>Users:</h3>
        <form action="" method="" class="search-form" id="adminUserSearchForm">
            @csrf
            <input name="query" id="adminUserSearchbar" type="text" placeholder="Enter username or email">
            <div class="disp-flex-gap-2">
                <button type="submit">Search</button>
                <div class="custom-radio">
                    <input type="radio" id="normal" name="usersToInclude" value="Normal" checked>
                    <label class="radio-label" for="normal">Normal</label>
                </div>
                <div class="custom-radio">
                    <input type="radio" id="all" name="usersToInclude" value="All">
                    <label class="radio-label" for="all">All</label>
                </div>
                <div class="custom-radio">
                    <input type="radio" id="blocked" name="usersToInclude" value="Blocked">
                    <label class="radio-label" for="blocked">Blocked</label>
                </div>
            </div>
        </form>
        <section id="adminUserSearchResults"></section>
        <div id="userPaginationContainer" class="mrgLeft2"></div>
    </div>
</section>