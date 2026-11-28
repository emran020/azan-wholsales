<form action="{{ route('admin.divisions.update', $division->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
               <div class="md-form mb-5">
                  <label for="division_name">Devision Name  <span style="color: red">*</span> </label>
                  <input type="text" name="division_name" id="division_name" value="{{$division->division_name}}" class="form-control" required>
                 
               </div>
               <div class="md-form mb-4">
                  <label for="bn_name">Bangla Name <span style="color: red">*</span> </label>
                  <input type="text" name="bn_name" id="bn_name" value="{{$division->bn_name}}" class="form-control" required>
               </div>
               <div class="md-form mb-4">
                  <label for="url">Url</label>
                  <input type="text" name="url" id="url" value="{{$division->url}}" class="form-control">
               </div>
            </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>