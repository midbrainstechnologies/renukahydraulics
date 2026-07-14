@extends('admin.admin-common')
@section('content')

  <div class="content-wrapper">
    <div class="profile">
      <div class="content">
        <h1>Edit Profile</h1>
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Photo Upload -->
            <fieldset>
                <div class="grid-35">
                    <label for="photo">Your Photo</label>
                </div>
                <div class="grid-65">
                    @if(Auth::user()->photo)
                    <img class="profile-up" src="{{ asset('asset_data/photo/' . Auth::user()->photo) }}" alt="User Photo">
                @else
                    <img class="profile-up" src="{{ asset('asset_data/photo/default-avatar.jpg') }}" alt="Default Avatar">
                @endif


                    <input type="file" name="photo" class="btn" />
                </div>
            </fieldset>

            <!-- Name -->
            <fieldset>
                <div class="grid-35">
                    <label for="name">Name</label>
                </div>
                <div class="grid-65">
                    <input type="text" name="name" id="name" value="{{ Auth::user()->name ?? '' }}" required />
                </div>
            </fieldset>

            <!-- Email -->
            <fieldset>
                <div class="grid-35">
                    <label for="email">Email Id</label>
                </div>
                <div class="grid-65">
                    <input type="email" name="email" id="email" value="{{ Auth::user()->email ?? '' }}" required />
                </div>
            </fieldset>

            <!-- Mobile -->
            <fieldset>
                <div class="grid-35">
                    <label for="mobile">Mobile</label>
                </div>
                <div class="grid-65">
                    <input type="text" name="mobile" id="mobile" value="{{ Auth::user()->mobile ?? '' }}" />
                </div>
            </fieldset>

            <!-- Address 1 -->
            <fieldset>
                <div class="grid-35">
                    <label for="address1">Address 1</label>
                </div>
                <div class="grid-65">
                    <input type="text" name="address1" id="address1" value="{{ Auth::user()->address1 ?? '' }}" />
                </div>
            </fieldset>

            <!-- Address 2 -->
            <fieldset>
                <div class="grid-35">
                    <label for="address2">Address 2</label>
                </div>
                <div class="grid-65">
                    <input type="text" name="address2" id="address2" value="{{ Auth::user()->address2 ?? '' }}" />
                </div>
            </fieldset>

            <button type="submit" class="btn btn-primary profile-submit">Submit</button>
        </form>


      </div>
    </div>
  </div>


  <!-- http://www.smashingmagazine.com/2013/08/08/release-livestyle-css-live-reload/ -->

@endsection
