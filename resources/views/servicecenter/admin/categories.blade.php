
@extends('servicecenter.admin.layouts.app')
@section('title', 'Categories')
@section('page-title', 'Categories')
@section('page-sub', 'Manage product categories & sub-categories')

@section('content')
<style>
  .category-form-box{
     display: flex;
     gap: 10px;
     align-items: flex-end;
  }
  .badge-gray {
    margin-top: 5px;
}
.input-field{
  width:100%;
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.add-subcategory-box{
  width:100%;
  display:flex;
  gap: 10px;
}

.subcategory-input {
    width: 100%;
    max-width: 300px;
}

@media(max-width:575px){
    .category-form-box{
     flex-direction: column;
  }
  
  .add-test-table-wrapper{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
}

.add-subcategory-box {
    flex-direction: column-reverse;
}

.subcategory-btn{
  display: flex;
  justify-content: end;
}
.subcategory-btn .btn{
   justify-content: center;
   width: inherit;
}

.subcategory-input {
    width: 100%;
    max-width: inherit;
}

.add-test-table-wrapper thead{
    display:none;
}

.add-test-table-wrapper,
.add-test-table-wrapper tbody,
.add-test-table-wrapper tr,
.add-test-table-wrapper td{
    display:block;
    width:100%;
}

.add-test-table-wrapper tr{
    background:#fff;
    border:1px solid #e9e9e9;
    border-radius:10px;
    padding:12px;
    margin-bottom:15px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
}

.add-test-table-wrapper td{
    border:none;
    padding:8px 0;
    position:relative;
    padding-left:42%;
    text-align:right;
    font-size:14px;
}

.add-test-table-wrapper td:before{
    position:absolute;
    left:0;
    text-align:left;
    font-weight:600;
    color:#555;
    font-size: 13px;
  }

  .add-test-table-wrapper td:nth-child(1):before{
      content:"Sub Category";
  }

  .add-test-table-wrapper td:nth-child(2):before{
      content:"Status";
  }

  .add-test-table-wrapper td:nth-child(3):before{
      content:"Action";
  }

  .add-test-table-wrapper td:last-child{
      text-align:right;
  }

  .add-test-table-wrapper .btn{
      width:auto;
  }

  .card-body form{
      flex-direction:column;
      gap:10px !important;
  }

  .card-body form input[type="text"]{
      max-width:100% !important;
      width:100%;
  }

  .card-body form button{
      width:100%;
  }
}
</style>

<div class="card">
  <div class="card-hdr"><div class="card-hdr-title">Add Category</div></div>
  <div class="card-body">
    <form method="POST" action="{{ route('service-center.admin.categories.store') }}">
      @csrf
  <div class="category-form-box">
      <div class="input-field">
        <label>Category Name *</label>
        <input type="text" name="name" required style="padding: 9px 12px">
      </div>
       <div class="category-btn-box">
      <button class="btn btn-yellow" type="submit" style="padding: 10px 12px; white-space:nowrap;">+ Add Category</button>
       </div>
  </div>
    </form>
  </div>
</div>

 <div class="alert alert-info">🗂️ Categories aur unke sub-categories yahan manage karein — ye Product Catalog aur Bulk Serial Generator dono me dropdown ke roop me use hote hain.</div>
  <div id="cat-list">
    {{-- <div class="card"><div class="card-body tbl-empty">Koi category nahi hai — "+ Add Category" par click karein.</div></div> --}}

    {{-- <div class="card">
      <div class="card-hdr">
        <div class="card-hdr-title">category name <span class="badge badge-gray" style="margin-left:6px;">1212</span></div>
        <div style="display:flex;gap:6px;">
          <button class="btn btn-outline btn-xs" onclick="openAddSubcategory('${c.id}')">+ Sub-category</button>
          <button class="btn btn-red btn-xs" onclick="deleteCategory('${c.id}')">Delete</button>
        </div>
      </div>
      <div class="card-body">
       <div class="chip-list"><span class="cat-chip">sub category name<span class="del" onclick="deleteSubcategory(1)">✕</span></span></div>
       <div style="font-size:12px;color:var(--muted);">Is category me abhi koi sub-category nahi hai.</div>
      </div>
    </div>
  </div> --}}

  @foreach ($categories as $category)
  <div class="card">
    <div class="card-hdr">
      <div class="card-hdr-title" style="display:flex; gap:6px; flex-wrap:wrap;">🗂️ {{ $category->name }}
        <span class="badge {{ $category->status==='active' ? 'badge-green' : 'badge-gray' }}"> {{ ucfirst($category->status) }}</span>
      </div>
      <div style="display:flex;gap:6px;">
        <form method="POST" action="{{ route('service-center.admin.categories.update', $category) }}" style="display:inline;">
          @csrf @method('PUT')
              <div class="input-field">
                <input type="hidden" name="name" value="{{ $category->name }}">
                <input type="hidden" name="status" value="{{ $category->status==='active' ? 'inactive' : 'active' }}">
              </div>
                 <button class="btn btn-outline btn-sm" type="submit">{{ $category->status==='active' ? 'Deactivate' : 'Activate' }}</button>
        </form>
        <form method="POST" action="{{ route('service-center.admin.categories.destroy', $category) }}" style="display:inline;" onsubmit="return confirm('Delete this category?');">
          @csrf @method('DELETE')
          <button class="btn btn-red btn-sm" type="submit">Delete</button>
        </form>
      </div>
    </div>
    <div class="card-body add-test-table-box">
      <table style="margin-bottom:12px;" class="add-test-table-wrapper">
        <thead><tr><th>Sub-Category</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse ($category->subCategories as $sub)
            <tr>
              <td>{{ $sub->name }}</td>
              <td><span class="badge {{ $sub->status==='active' ? 'badge-green' : 'badge-gray' }}">{{ ucfirst($sub->status) }}</span></td>
              <td>
                <form method="POST" action="{{ route('service-center.admin.categories.sub.destroy', $sub) }}" style="display:inline;" onsubmit="return confirm('Delete this sub-category?');">
                  @csrf @method('DELETE')
                  <button class="btn btn-red btn-sm" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="3" style="color:var(--muted);">No sub-categories yet.</td></tr>
          @endforelse
        </tbody>
      </table>
      <form method="POST" action="{{ route('service-center.admin.categories.sub.store', $category) }}" style="display:flex;gap:10px;">
        @csrf
        <div class="add-subcategory-box">
            <div class="subcategory-input">
              <input type="text" name="name" placeholder="e.g. Split AC" required />
            </div>
            <div class="subcategory-btn">
              <button class="btn btn-outline" type="submit" style="white-space:nowrap;">+ Add Sub-Category</button>
            </div>
         </div>
      </form>
    </div>
  </div>
@endforeach

  


@endsection