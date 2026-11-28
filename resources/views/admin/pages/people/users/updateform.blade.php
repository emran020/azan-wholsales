<form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    {{--  --}}
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name</label>
            <input type="text" name="name" value="{{ $user->name }}" id="name" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="email">Email Address</label>
            <input type="email" name="email" id="email" value="{{ $user->email }}"
                class="form-control validate" readonly required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="phone">Phone</label>
            <input type="text" name="phone" id="phone" value="{{ $user->phone }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="address">Address</label>
            <input type="text" name="address" id="address" value="{{ $user->address }}"
                class="form-control validate">
        </div>
        {{-- <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="password">Password</label>
            <input type="password" name="password" id="password" Class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="password_confirmation">Confirm Password</label>
            <input type="password" name="confirm-password" id="password_confirmation" class="form-control validate" required>
        </div> --}}
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="role">User Roles</label>

            <span id="selectRole">
                <select name="role[]" id="role" class="form-control" multiple="">
                    @forelse ($user->getRoleNames() as $v)
                        <option value="{{ $v }}">{{ $v }}</option>
                    @empty
                        <option value="">Select One</option>
                    @endforelse
                    @forelse ($roles as $role)
                        <option value="{{ $role->id }}"
                            {{ $user->getRoleNames() == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                    @empty
                        <option value="">Data not fund</option>
                    @endforelse
                </select>
            </span>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
            <select name="warehouse_id" id="warehouse_id" class="form-control select">
                <option value="">Select Warehouse</option>
                @forelse ($warehouse as $item)
                    <option value="{{ $item->id }}" {{ $user->warehouse_id == $item->id ? 'selected' : '' }}>
                        {{ ucfirst($item->name) }}</option>
                @empty
                    <option value="">Data not fund</option>
                @endforelse
            </select>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="status">Status</label>
            <select name="status" id="status" class="form-control select" required>
                <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Deactive</option>
            </select>
        </div>

    </div>


    <div class="modal-footer">

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update User</button>
        </div>
    </div>
</form>
