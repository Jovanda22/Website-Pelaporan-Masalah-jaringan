@extends('layouts.master')

@section('content')
<div class="container mt-5">
    <h3>🔍 System Check</h3>
    <table class="table table-bordered mt-3">
        <tr><th>PHP Version</th><td>{{ $phpVersion }}</td></tr>
        <tr><th>Memory Limit</th><td>{{ $memoryLimit }}</td></tr>
        <tr><th>Execution Time</th><td>{{ $executionTime }} sec</td></tr>
        <tr><th>Web Server</th><td>{{ $serverSoftware }}</td></tr>
        <tr><th>Framework</th><td>Laravel {{ $framework }}</td></tr>
        <tr><th>Network Speed</th><td>{{ $networkSpeed }}</td></tr>
    </table>
</div>
@endsection
