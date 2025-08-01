<script>
    @section('success')
    toastr.success('{{$value}}',"Thoong bao");
    @endsession
    @session('error')
    toastr.console.error('{{$value}}',"Bao loi");
    @endsession
</script>

