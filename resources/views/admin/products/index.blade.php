@extends('layouts.app')
@section('title','Product Master')
@section('page-title','Product master')
@section('page-subtitle','Manage electrical appliance product catalogue')
@section('topbar-actions')
  <button onclick="document.getElementById('modal').style.display='flex'" class="btn btn-primary"><i class="ti ti-plus"></i> Add product</button>
@endsection
@section('content')
<div class="table-card">
  <div class="table-header">
    <div class="table-title">All products ({{ $products->total() }})</div>
  </div>
  <table>
    <thead><tr><th>Product code</th><th>Product name</th><th>Category</th><th>Model no.</th><th>Records</th><th>Created</th><th></th></tr></thead>
    <tbody>
      @forelse($products as $p)
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $p->product_code ?? '—' }}</td>
        <td style="font-weight:500;color:#fff">{{ $p->name }}</td>
        <td style="color:#9ca3af">{{ $p->category }}</td>
        <td style="font-family:monospace;color:#6b7280">{{ $p->model_number }}</td>
        <td><span class="badge badge-blue">{{ $p->test_records_count }}</span></td>
        <td style="color:#6b7280">{{ $p->created_at->format('d M y') }}</td>
        <td>
          <div style="display:flex;gap:6px">
            <button onclick="editProduct({{ $p->toJson() }})" class="btn btn-secondary btn-sm"><i class="ti ti-edit"></i></button>
            <form method="POST" action="{{ route('admin.products.destroy', $p->id) }}" onsubmit="return confirm('Delete?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;color:#6b7280;padding:40px">No products yet</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="padding:16px 20px;border-top:1px solid #1e2535">{{ $products->links('vendor.pagination.simple-tailwind') }}</div>
</div>

<div id="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:1000;align-items:center;justify-content:center">
  <div style="background:#161b27;border:1px solid #2d3748;border-radius:14px;padding:32px;width:520px;max-width:95vw">
    <h3 id="modal-title" style="font-size:16px;font-weight:600;color:#fff;margin-bottom:20px">Add product</h3>
    <form id="product-form" method="POST" action="{{ route('admin.products.store') }}">
      @csrf
      <input type="hidden" id="form-method" name="_method" value="">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Product code <span style="color:#6b7280;font-size:11px">(10 digits)</span></label>
          <input class="form-control" type="text" name="product_code" id="p-code" maxlength="10" placeholder="e.g. CF56000001">
        </div>
        <div class="form-group">
          <label class="form-label">Product name</label>
          <input class="form-control" type="text" name="name" id="p-name" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Category</label>
          <input class="form-control" type="text" name="category" id="p-cat" placeholder="e.g. Fans, Geysers">
        </div>
        <div class="form-group">
          <label class="form-label">Model number</label>
          <input class="form-control" type="text" name="model_number" id="p-model">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" id="p-desc" rows="2"></textarea>
      </div>
      <div style="display:flex;gap:10px;margin-top:4px">
        <button type="submit" class="btn btn-primary">Save product</button>
        <button type="button" onclick="document.getElementById('modal').style.display='none'" class="btn btn-secondary">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function editProduct(p) {
  document.getElementById('modal-title').textContent = 'Edit product';
  document.getElementById('product-form').action = '/admin/products/' + p.id;
  document.getElementById('form-method').value = 'PUT';
  document.getElementById('p-code').value = p.product_code || '';
  document.getElementById('p-name').value = p.name;
  document.getElementById('p-cat').value = p.category || '';
  document.getElementById('p-model').value = p.model_number || '';
  document.getElementById('p-desc').value = p.description || '';
  document.getElementById('modal').style.display = 'flex';
}
</script>
@endpush
