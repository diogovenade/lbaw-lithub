<article data-id="{{ $user->id }}" class="userCard">
    <div class="userInfo">
        <p>{{$user->name}}</p>
        <p>{{$user->email}}</p>
    </div>
    <section>
        <a href="{{route('activeOrders.list', ['id' => $user->id])}}"><button>Active Orders</button></a>
        <a><button>Block User</button></a>
        <a><button>Ban User</button></a>
        <a href="{{route('admin.user.edit', ['id' => $user->id])}}"><button>Edit Profile</button></a>
    </section>
</article>