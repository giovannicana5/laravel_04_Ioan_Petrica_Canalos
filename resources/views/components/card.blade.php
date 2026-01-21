<div class="card" style="width: 18rem;">
    <img src="https://picsum.photos/300" class="card-img-top" alt="...">
    <div class="card-body">
        <h5 class="card-title">{{$name}}</h5>
        <h6 class="card-subtitle mb-2 text-body-secondary">{{$shop['merchandise']}}</h6>
        <a href="{{route('markets-detail', ['name' => $shop['name']])}}" class="btn btn-primary">Leggi di più</a>
    </div>
</div>