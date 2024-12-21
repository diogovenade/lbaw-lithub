<section id="manageBooksWrapper" class="adminBodyOption">
    @push('scripts')
        <script src="{{ asset('js/adminBookSearch.js') }}" defer></script>
    @endpush
    <nav class="disp-flex-column">
        <button onclick="window.location.href='{{route('AddBookForm')}}';">Add Book</button>
        <button onclick="window.location.href='{{route('AddAuthorForm')}}';">Add Author</button>
        <button onclick="window.location.href='{{route('addCategoryForm')}}';">Add Category</button>
        <button onclick="window.location.href='{{route('remCategoryForm')}}';">Remove Category</button>
    </nav>
    <section>
        <h3>Books:</h3>
        <div>
            <form method="" class="adminSearch search-form" id ="adminBookSearchForm">
                @csrf
                <div class="adminSearchOption">
                    <span> <input type="radio" name="booksToInclude" value="Visible" checked>Visible</span>
                    <span> <input type="radio" name="booksToInclude" value="All" >All</span>
                    <span> <input type="radio" name="booksToInclude" value="Hidden" >Hidden</span>
                    <span> <input type="radio" name="booksToInclude" value="Discounted" >Discounted</span>
                </div>
                <select id="adminSearchType" class="autoMargin">
                    <option value="Books">Books</option>
                    <option value="Authors">Authors</option>
                </select>
                <div class="searchbarWraper">
                    <input type="text" id="adminBookSearchbar" placeholder="Search..." name="adminQuery">
                    <button id="adminSearchIcon" type="submit">
                        <i class="fa-solid fa-magnifying-glass fa-lg" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
        </div>
        <div id="adminBookSearchResults">
        </div>
        <div id="bookPaginationContainer" class="pagination"></div>

        
    </section>
</section>