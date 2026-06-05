@if (Route::has('login'))
    <script>window.location = "{{ route('login') }}";</script>
@endif
