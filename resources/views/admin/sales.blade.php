@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Sales Management</h1>
    <a href="{{ route('admin.sales.create') }}" class="btn btn-primary">Record New Sale</a>
    
    <h2>Sales List</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total Amount</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->id }}</td>
                <td>{{ $sale->customer->name }}</td>
                <td>{{ number_format($sale->total_amount, 2) }}</td>
                <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('admin.sales.show', $sale->id) }}" class="btn btn-info">View</a>
                    <a href="{{ route('admin.sales.edit', $sale->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection