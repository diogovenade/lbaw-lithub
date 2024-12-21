<section id="manageOrdersWrapper" class="adminBodyOption" hidden>
    @push('scripts')
        <script src="{{ asset('js/adminOrderSearch.js') }}" defer></script>
    @endpush
    <section class="searchOrder">
        <h3>Orders:</h3>
        <div>
            <form method="" class="disp-flex marg-h-1 search-form" id ="adminOrderSearchForm">
                @csrf
                <div class="leftSpaced disp-flex-gap-2">
                    <button class="button iconButton">
                        Search
                        <button id="adminSearchIcon" type="submit">
                            <i class="fa-solid fa-magnifying-glass fa-lg" aria-hidden="true"></i>
                        </button>
                    </button>
                    <span> <input type="radio" name="ordersToInclude" value="All" checked>All</span>
                    <span> <input type="radio" name="ordersToInclude" value="Pending">Pending</span>
                    <span> <input type="radio" name="ordersToInclude" value="Shipped">Shipped</span>
                </div>

                
            </form>
        </div>
        <div id="adminOrderSearchResults">
        </div>
        <div id="orderPaginationContainer" class="pagination"></div>

        
    </section>
</section>