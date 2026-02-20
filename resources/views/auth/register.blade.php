@extends('layout.frontend')

@section('content')
 <script>
    window.location.href = "{{ url('/login') }}";
</script>
@endsection
