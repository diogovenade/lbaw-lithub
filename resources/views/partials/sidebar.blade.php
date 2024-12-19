<aside class="lateral-menu">
    <section>
        <h3 class="sideBarHeader"><ins>Filters</ins></h3>
        
        <!-- Order By Filter -->
        <div id="order-by-filter" class="filter-wrapper" style="margin-bottom: 20px; text-align: center;">
            <form method="GET" id="orderForm" class="mb-0">
                <input type="hidden" name="q" value="{{ $query }}">
                <input type="hidden" name="searchType" value="{{ $type }}">
                <input type="hidden" name="genres" value="{{ request('genres') }}">
                <input type="hidden" name="languages" value="{{ request('languages') }}">
                <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                <select id="orderBy" name="orderBy" class="form-select" style="display: inline-block; height: 30px; width: 160px; font-size: 14px;" onchange="document.getElementById('orderForm').submit();">
                    <option value="" {{ request('orderBy') === '' ? 'selected' : '' }}>Order By</option>
                    <option value="price_asc" {{ request('orderBy') === 'price_asc' ? 'selected' : '' }}>Price (Low to High)</option>
                    <option value="price_desc" {{ request('orderBy') === 'price_desc' ? 'selected' : '' }}>Price (High to Low)</option>
                    <option value="title_asc" {{ request('orderBy') === 'title_asc' ? 'selected' : '' }}>Title (A-Z)</option>
                    <option value="title_desc" {{ request('orderBy') === 'title_desc' ? 'selected' : '' }}>Title (Z-A)</option>
                    <option value="pub_date_asc" {{ request('orderBy') === 'pub_date_asc' ? 'selected' : '' }}>Publish Date (Oldest)</option>
                    <option value="pub_date_desc" {{ request('orderBy') === 'pub_date_desc' ? 'selected' : '' }}>Publish Date (Newest)</option>
                </select>
            </form>
        </div>

        <!-- Genre Filter -->
        <div id="genre-filter" class="filter-wrapper">
            <button class="dropdown-btn hidden">Select Genres</button>
            <div class="dropdown-content hidden">
                @foreach(App\Models\Category::genres() as $category)
                    <div class="custom-checkbox">
                        <input type="checkbox" 
                        name="genres[]" 
                        value="{{ $category->id }}" 
                        id="genre-{{ $category->id }}"
                        class="genre-checkbox"
                        {{ in_array($category->id, explode(',', request('genres', ''))) ? 'checked' : '' }}>
                        <label for="genre-{{ $category->id }}" class="checkbox-label">{{ $category->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Language Filter -->
        <div id="language-filter" class="filter-wrapper" style="margin-top: 20px;">
            <button class="dropdown-btn hidden">Select Language</button>
            <div class="dropdown-content hidden">
                @foreach(['English', 'Portuguese', 'French', 'Spanish', 'German'] as $language)
                    <div class="custom-checkbox">
                        <input type="checkbox" 
                        name="languages[]" 
                        value="{{ $language }}" 
                        id="language-{{ $language }}"
                        class="language-checkbox"
                        {{ in_array($language, explode(',', request('languages', ''))) ? 'checked' : '' }}>
                        <label for="language-{{ $language }}" class="checkbox-label">{{ $language }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Price Filter -->
        <div id="price-filter" class="filter-wrapper" style="margin-top: 20px;">
            <button class="dropdown-btn hidden">Select Price</button>
            <div class="dropdown-content hidden">
                <label for="min-price">Min Price:</label>
                <input type="number" id="min-price" value="{{ request('min_price', '') }}" placeholder="0">
                
                <label for="max-price">Max Price:</label>
                <input type="number" id="max-price" value="{{ request('max_price', '') }}" placeholder="1000">
            </div>
        </div>

        <!-- Date Filter -->
        <div id="date-filter" class="filter-wrapper" style="margin-top: 20px;">
            <button class="dropdown-btn hidden">Select Date</button>
            <div class="dropdown-content hidden">
                <label for="start-date">Start Date:</label>
                <input type="date" id="start-date" value="{{ request('start_date', '') }}">

                <label for="end-date">End Date:</label>
                <input type="date" id="end-date" value="{{ request('end_date', '') }}">
            </div>
        </div>

        <!-- Apply & Reset Filters Button -->
        <div id="apply-filters" class="filter-wrapper" style="margin-top: 20px;">
            <button id="apply-all-filters" class="apply-button hidden">Apply</button>
            <button id="reset-all-filters" class="reset-button hidden">Reset</button>
        </div>
 
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropdownBtns = document.querySelectorAll('.dropdown-btn');
            const dropdownContents = document.querySelectorAll('.dropdown-content');
            const applyFiltersBtn = document.getElementById('apply-all-filters');
            const resetFiltersBtn = document.getElementById('reset-all-filters');

            // Open dropdowns based on URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const openFilters = urlParams.getAll('open_filters[]');

            if (openFilters.length > 0) {
                openFilters.forEach(index => {
                    if (dropdownBtns[index]) {
                        dropdownBtns[index].classList.remove('hidden');
                        dropdownContents[index].classList.remove('hidden');
                    }
                });
            }

            // Toggle dropdown visibility
            dropdownBtns.forEach((btn, index) => {
                btn.addEventListener('click', function () {
                    dropdownContents[index].classList.toggle('hidden');
                });
            });

            // Apply Filters Button Logic
            applyFiltersBtn.addEventListener('click', function () {
                const url = new URL(window.location.href);

                // Track open filters by their indices
                const openFilterIndices = Array.from(dropdownContents)
                    .map((content, index) => (!content.classList.contains('hidden') ? index : null))
                    .filter(index => index !== null);

                if (openFilterIndices.length > 0) {
                    url.searchParams.delete('open_filters[]');
                    openFilterIndices.forEach(index => {
                        url.searchParams.append('open_filters[]', index);
                    });
                } else {
                    url.searchParams.delete('open_filters[]');
                }

                // Handle genres
                const selectedGenres = Array.from(document.querySelectorAll('.genre-checkbox'))
                    .filter(cb => cb.checked)
                    .map(cb => cb.value);
                if (selectedGenres.length > 0) {
                    url.searchParams.set('genres', selectedGenres.join(','));
                } else {
                    url.searchParams.delete('genres');
                }

                // Handle languages
                const selectedLanguages = Array.from(document.querySelectorAll('.language-checkbox'))
                    .filter(cb => cb.checked)
                    .map(cb => cb.value);
                if (selectedLanguages.length > 0) {
                    url.searchParams.set('languages', selectedLanguages.join(','));
                } else {
                    url.searchParams.delete('languages');
                }

                // Handle price filters
                const minPrice = document.getElementById('min-price').value;
                const maxPrice = document.getElementById('max-price').value;

                if (minPrice) url.searchParams.set('min_price', minPrice);
                else url.searchParams.delete('min_price');

                if (maxPrice) url.searchParams.set('max_price', maxPrice);
                else url.searchParams.delete('max_price');

                // Handle date filters
                const startDate = document.getElementById('start-date').value;
                const endDate = document.getElementById('end-date').value;

                if (startDate) url.searchParams.set('start_date', startDate);
                else url.searchParams.delete('start_date');

                if (endDate) url.searchParams.set('end_date', endDate);
                else url.searchParams.delete('end_date');

                // Reload page with updated filters
                window.location.href = url;
            });

            // Reset Filters Button Logic
            resetFiltersBtn.addEventListener('click', function () {
                const url = new URL(window.location.href);

                // Remove all filter parameters
                url.searchParams.delete('apply_filters');
                url.searchParams.delete('genres');
                url.searchParams.delete('languages');
                url.searchParams.delete('min_price');
                url.searchParams.delete('max_price');
                url.searchParams.delete('start_date');
                url.searchParams.delete('end_date');
                url.searchParams.delete('orderBy');  // Remove the orderBy parameter

                // Reset "Order By" to the default option
                const orderBySelect = document.getElementById('orderBy');
                orderBySelect.value = ''; // Set to "Order By" option

                // Reload page without any filters
                window.location.href = url;
            });

        });


        </script>
    </section>
</aside>