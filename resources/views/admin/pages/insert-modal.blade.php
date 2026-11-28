  {{-- Start Insert Modal --}}
  <div class="modal fade" id="modalAddUserForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
      aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h4 class="modal-title w-100 font-weight-bold">Add User</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body mx-6">
                  <p>Please update the information below. The field labels marked with * are required input fields.</p>
              </div>
              <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  {{--  --}}
                  <div class="modal-body mx-6">

                      <div class="md-form mb-4">
                          <label data-error="wrong" data-success="right" for="name">Name</label>
                          <input type="text" name="name" id="name" class="form-control validate" required>
                      </div>

                      <div class="md-form mb-4">
                          <label data-error="wrong" data-success="right" for="email">Email Address</label>
                          <input type="email" name="email" id="email" class="form-control validate">
                      </div>
                      <div class="md-form mb-4">
                          <label data-error="wrong" data-success="right" for="password">Password</label>
                          <input type="password" name="password" id="password" Class="form-control validate" required>
                      </div>
                      <div class="md-form mb-4">
                          <label data-error="wrong" data-success="right" for="password_confirmation">Confirm
                              Password</label>
                          <input type="password" name="confirm-password" id="password_confirmation"
                              class="form-control validate" required>
                      </div>
                      <div class="md-form mb-4">
                          <label data-error="wrong" data-success="right" for="">User Roles</label>

                          <span id="selectRole">
                              <select name="role" id="" class="form-control">
                                  <option value="" aria-readonly="">Select One</option>
                                  @forelse ($roles as $role)

                                      <option value="{{ $role->id }}">{{ $role->name }}</option>
                                  @empty
                                      <option value="">Data not fund</option>
                                  @endforelse
                              </select>
                          </span>
                      </div>

                  </div>

                  <div class="modal-footer d-flex justify-content-center">
                      <button class="btn btn-primary">Add Users</button>
                  </div>
              </form>
          </div>
      </div>
  </div>
  {{-- End Insert Modal --}}
