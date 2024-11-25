<article data-id="{{ $user->id }}" class="userCard">
    <div class="userInfo">
        <p>{{$user->name}}</p>
        <p>{{$user->email}}</p>
    </div>
    <section>
        <a><button>Active Orders</button></a>
        <a><button>Block User</button></a>
        <a><button>Ban User</button></a>
    </section>
</article>