<x-layout>
    <header class="container-fluid">
        <div class="row vh-100 header-custom">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <h1 class="text-center fw-bold">Chi siamo</h1>
            </div>
        </div>
    </header>
    <section class="container-fluid">
        <div class="row section-custom">
            <div class="col-12 p-5">
                <h2 class="text-center title-custom">Lista dei dipendenti</h2>
            </div>
            @foreach($employeers as $employeer)
                <div class="co-12 col-md-3 p-5">
                    <div class="card" style="width: 18rem;">
                        <img src="https://picsum.photos/300" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">{{$employeer['name']}} {{$employeer['surname']}}</h5>
                            <h6>{{$employeer['role']}}</h6>
                            <a href="{{route('about-us-detail', ['name' => $employeer['name'] ])}}" class="btn btn-primary">Dettaglio del dipendente</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
