@if(session('success'))
    <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 border border-green-200"><i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 border border-red-200">
        <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
