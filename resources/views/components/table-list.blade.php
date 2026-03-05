<div class="card-body p-0 table-responsive">
    <table class="table table-striped">
        <thead>
            @isset($header)
                <tr>{{ $header }}</tr>
            @endisset
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>