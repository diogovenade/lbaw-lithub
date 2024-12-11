<article data-id="{{ $user->id }}" class="userCard">
    <div class="userInfo">
        <p>{{$user->name}}</p>
        <p>{{$user->email}}</p>
    </div>
    <section>
        <a href="{{route('activeOrders.list', ['id' => $user->id])}}"><button>Active Orders</button></a>
        <a><button>Block User</button></a>
        <a><button>Ban User</button></a>
        <form method="POST" action="{{ route('user.delete', ['id' => $user->id]) }}" style="display:inline;" id="delete-user-form-{{ $user->id }}">
            @csrf
            @method('DELETE')
            <button type="button" class="delete-user" data-user-id="{{ $user->id }}">Delete User</button>
        </form>
    </section>
</article>

<script>
    document.querySelectorAll('.delete-user').forEach(button => {
        button.addEventListener('click', function () {
            const userId = this.getAttribute('data-user-id');
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                document.getElementById('delete-user-form-' + userId).submit();
            }
        });
    });
</script>