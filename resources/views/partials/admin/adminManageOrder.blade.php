<section id="manageOrdersWrapper" class="adminBodyOption" hidden>
    @push('scripts')
        <script src="{{ asset('js/adminOrderSearch.js') }}" defer></script>
    @endpush
    <section class="searchOrder">
        <h3>Orders:</h3>
        <div>
            <form method="" class="disp-flex marg-h-1 search-form" id ="adminOrderSearchForm">
                @csrf
                <select id="orderType" class="marg-h-1 width-auto">
                    <option value="All">All</option>
                    <option value="Pending">Pending</option>
                    <option value="Shipped">Shipped</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Canceled">Canceled</option>

                </select>
                <div class="leftSpaced">
                    <button class="button iconButton">
                        Search
                        <button id="adminSearchIcon" type="submit">
                            <i class="fa-solid fa-magnifying-glass fa-lg" aria-hidden="true"></i>
                        </button>
                    </button>
                    
                </div>
            </form>
        </div>
        <div id="adminOrderSearchResults">
        </div>
        <div id="orderPaginationContainer" class="pagination"></div>

        
    </section>
</section>