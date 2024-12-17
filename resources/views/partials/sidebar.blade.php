<aside class="lateral-menu">
    <section>
        <h3 class="sideBarHeader"><ins>Filters</ins></h3>
        
        <!-- Genre Filter -->
        <div id="genre-filter">
            <button class="dropdown-btn">Select Genres</button>
            <div class="dropdown-content hidden">
                @foreach(App\Models\Category::genres() as $category)
                    <label>
                        <input type="checkbox" 
                               name="genres[]" 
                               value="{{ $category->id }}" 
                               class="genre-checkbox"
                               {{ in_array($category->id, explode(',', request('genres', ''))) ? 'checked' : '' }}>
                        {{ $category->name }}
                    </label>
                @endforeach
            </div>
        </div>
        
        <!-- Language Filter -->
        <div id="language-filter" style="margin-top: 20px;">
            <button class="dropdown-btn">Select Language</button>
            <div class="dropdown-content hidden">
                @foreach(['English', 'Portuguese', 'French', 'Spanish', 'German'] as $language)
                    <label>
                        <input type="checkbox" 
                               name="languages[]" 
                               value="{{ $language }}" 
                               class="language-checkbox"
                               {{ in_array($language, explode(',', request('languages', ''))) ? 'checked' : '' }}>
                        {{ $language }}
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Price Filter -->
        <div id="price-filter" style="margin-top: 20px;">
            <label for="min-price">Min Price:</label>
            <input type="number" id="min-price" value="{{ request('min_price', '') }}" placeholder="0">
            
            <label for="max-price">Max Price:</label>
            <input type="number" id="max-price" value="{{ request('max_price', '') }}" placeholder="1000">
            
            <button id="apply-price-filter">Apply</button>
        </div>

        <!-- Date Filter -->
        <div id="date-filter" style="margin-top: 20px;">
            <label for="start-date">Start Date:</label>
            <input type="date" id="start-date" value="{{ request('start_date', '') }}">

            <label for="end-date">End Date:</label>
            <input type="date" id="end-date" value="{{ request('end_date', '') }}">

            <button id="apply-date-filter">Apply</button>
        </div>

        <script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdownBtns = document.querySelectorAll('.dropdown-btn');
    const dropdownContents = document.querySelectorAll('.dropdown-content');

    // Toggle dropdown visibility for each filter
    dropdownBtns.forEach((btn, index) => {
        btn.addEventListener('click', function () {
            dropdownContents[index].classList.toggle('hidden');
        });
    });

    // Checkbox update logic for both genres and languages
    const updateURL = (checkboxes, paramName) => {
        const selectedValues = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        const url = new URL(window.location.href);
        if (selectedValues.length > 0) {
            url.searchParams.set(paramName, selectedValues.join(','));
        } else {
            url.searchParams.delete(paramName);
        }
        window.location.href = url;
    };

    // Handle genres
    const genreCheckboxes = document.querySelectorAll('.genre-checkbox');
    genreCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => updateURL(genreCheckboxes, 'genres'));
    });

    // Handle languages
    const languageCheckboxes = document.querySelectorAll('.language-checkbox');
    languageCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => updateURL(languageCheckboxes, 'languages'));
    });

    // Handle price filter
    const minPriceInput = document.getElementById('min-price');
    const maxPriceInput = document.getElementById('max-price');
    const applyPriceFilter = document.getElementById('apply-price-filter');

    applyPriceFilter.addEventListener('click', function () {
        const url = new URL(window.location.href);
        const minPrice = minPriceInput.value;
        const maxPrice = maxPriceInput.value;

        if (minPrice) {
            url.searchParams.set('min_price', minPrice);
        } else {
            url.searchParams.delete('min_price');
        }

        if (maxPrice) {
            url.searchParams.set('max_price', maxPrice);
        } else {
            url.searchParams.delete('max_price');
        }

        window.location.href = url;
    });

    // Handle date filter
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    const applyDateFilter = document.getElementById('apply-date-filter');

    applyDateFilter.addEventListener('click', function () {
        const url = new URL(window.location.href);
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;

        if (startDate) {
            url.searchParams.set('start_date', startDate);
        } else {
            url.searchParams.delete('start_date');
        }

        if (endDate) {
            url.searchParams.set('end_date', endDate);
        } else {
            url.searchParams.delete('end_date');
        }

        window.location.href = url;
    });
});
        </script>
    </section>
</aside>
