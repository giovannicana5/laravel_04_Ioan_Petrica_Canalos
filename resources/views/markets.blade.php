<x-layout>
    <header class="container-fluid">
        <div class="row h-100 vh-100 header-custom">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <h1 class="text-light display-1 fw-bold title">Servizi</h1>
            </div>
        </div>
    </header>
    <section class="container-fluid">
        <div class="row h-100 p-5 d-flex justify-content-around align-items-center section-custom">
            <div class="col-12 p-5">
                <h1 class="text-center text-light">Lista dei negozi del centro commerciale</h1>
            </div>
            @foreach($shops as $shop)
                <div class="col-12 col-md-3">
                    <x-card 
                    :shop="$shop"
                    name="{{$shop['name']}}"/>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
