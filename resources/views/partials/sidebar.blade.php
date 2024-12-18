<aside class="lateral-menu">
    <section>
        <h3 class="sideBarHeader"><ins>Filters</ins></h3>
        
        <!-- Genre Filter -->
<div id="genre-filter" class="filter-wrapper">
    <button class="dropdown-btn hidden">Select Genres</button>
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
<div id="language-filter" class="filter-wrapper" style="margin-top: 20px;">
    <button class="dropdown-btn hidden">Select Language</button>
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

<!-- Apply Filters Button -->
<div id="apply-filters" class="filter-wrapper" style="margin-top: 20px;">
    <button id="apply-all-filters" class="apply-button hidden">Apply Filters</button>
</div>

<!-- Reset Filters Button -->
<div id="reset-filters" class="filter-wrapper" style="margin-top: 20px;">
    <button id="reset-all-filters" class="reset-button hidden">Reset Filters</button>
</div>
 
<script>

document.addEventListener('DOMContentLoaded', function () {
    const dropdownBtns = document.querySelectorAll('.dropdown-btn');
    const dropdownContents = document.querySelectorAll('.dropdown-content');
    const applyFiltersBtn = document.getElementById('apply-all-filters');
    const resetFiltersBtn = document.getElementById('reset-all-filters');

    // Initially hide all dropdown buttons
    dropdownBtns.forEach(btn => btn.classList.add('hidden'));
    applyFiltersBtn.classList.add('hidden');
    resetFiltersBtn.classList.add('hidden');

    // Reveal buttons on click
    document.addEventListener('click', function (event) {
        if (event.target.matches('.dropdown-btn.hidden')) {
            event.target.classList.remove('hidden');
        }
    });

    // Toggle dropdown visibility
    dropdownBtns.forEach((btn, index) => {
        btn.addEventListener('click', function () {
            dropdownContents[index].classList.toggle('hidden');
        });
    });

    // Apply Filters Button Logic
    applyFiltersBtn.addEventListener('click', function () {
        const url = new URL(window.location.href);

        // Add the "apply_filters" flag
        url.searchParams.set('apply_filters', 'true');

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

        // Reload page without any filters
        window.location.href = url;
    });
});


</script>
    </section>
</aside>