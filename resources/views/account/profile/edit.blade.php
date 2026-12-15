@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
@php
    use App\Http\Requests\Account\ParentProfileRequest as P;
    // Small helper so every field is written the same way.
    $val = fn (string $key) => old($key, $parent[$key] ?? '');
@endphp
<h1 style="font-size:2rem" class="mb-1">My Profile</h1>
<p class="mb-4" style="color:var(--ec-muted);font-size:.85rem">Your details, based on the BPPOKU applicant / next-of-kin section.</p>

<form method="POST" action="{{ route('account.profile.update') }}" novalidate style="max-width:620px">
    @csrf
    @method('PUT')

    {{-- Personal information --}}
    <div class="ec-panel p-4 mb-3">
        <h2 class="h5 mb-3">Personal information</h2>

        <div class="mb-3">
            <label for="fullName" class="form-label">Full Name</label>
            <input type="text" id="fullName" name="fullName" value="{{ $val('fullName') }}"
                   class="form-control @error('fullName') is-invalid @enderror">
            @error('fullName') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="icNumber" class="form-label">IC Number (MyKad)</label>
                <input type="text" id="icNumber" name="icNumber" placeholder="e.g. 900101-01-1234" value="{{ $val('icNumber') }}"
                       class="form-control @error('icNumber') is-invalid @enderror">
                @error('icNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="citizenship" class="form-label">Citizenship</label>
                <select id="citizenship" name="citizenship" class="form-select @error('citizenship') is-invalid @enderror">
                    <option value="">Select citizenship</option>
                    @foreach (P::CITIZENSHIPS as $o)
                        <option value="{{ $o }}" @selected($val('citizenship') === $o)>{{ $o }}</option>
                    @endforeach
                </select>
                @error('citizenship') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label for="relationshipToChild" class="form-label">Relationship to Child</label>
            <select id="relationshipToChild" name="relationshipToChild" class="form-select @error('relationshipToChild') is-invalid @enderror">
                <option value="">Select relationship</option>
                @foreach (P::RELATIONSHIPS as $o)
                    <option value="{{ $o }}" @selected($val('relationshipToChild') === $o)>{{ $o }}</option>
                @endforeach
            </select>
            @error('relationshipToChild') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    {{-- Contact --}}
    <div class="ec-panel p-4 mb-3">
        <h2 class="h5 mb-3">Contact</h2>
        <div class="mb-3">
            <label for="email" class="form-label">Email (cannot be changed)</label>
            <input type="email" id="email" value="{{ $parent['email'] }}" class="form-control" readonly>
        </div>
        <div>
            <label for="phoneNumber" class="form-label">Mobile Phone Number</label>
            <input type="text" id="phoneNumber" name="phoneNumber" value="{{ $val('phoneNumber') }}"
                   class="form-control @error('phoneNumber') is-invalid @enderror">
            @error('phoneNumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    {{-- Address --}}
    <div class="ec-panel p-4 mb-3">
        <h2 class="h5 mb-3">Address</h2>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea id="address" name="address" rows="2" placeholder="House no., street, area"
                      class="form-control @error('address') is-invalid @enderror">{{ $val('address') }}</textarea>
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="postcode" class="form-label">Postcode</label>
                <input type="text" id="postcode" name="postcode" value="{{ $val('postcode') }}"
                       class="form-control @error('postcode') is-invalid @enderror">
                @error('postcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="city" class="form-label">City</label>
                <input type="text" id="city" name="city" value="{{ $val('city') }}"
                       class="form-control @error('city') is-invalid @enderror">
                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="state" class="form-label">State</label>
                <select id="state" name="state" class="form-select @error('state') is-invalid @enderror">
                    <option value="">Select state</option>
                    @foreach (P::STATES as $o)
                        <option value="{{ $o }}" @selected($val('state') === $o)>{{ $o }}</option>
                    @endforeach
                </select>
                @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- Education and occupation --}}
    <div class="ec-panel p-4 mb-3">
        <h2 class="h5 mb-3">Education and occupation</h2>
        <div class="mb-3">
            <label for="educationLevel" class="form-label">Education Level</label>
            <select id="educationLevel" name="educationLevel" class="form-select @error('educationLevel') is-invalid @enderror">
                <option value="">Select education level</option>
                @foreach (P::EDUCATION_LEVELS as $o)
                    <option value="{{ $o }}" @selected($val('educationLevel') === $o)>{{ $o }}</option>
                @endforeach
            </select>
            @error('educationLevel') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="occupation" class="form-label">Occupation</label>
                <input type="text" id="occupation" name="occupation" value="{{ $val('occupation') }}"
                       class="form-control @error('occupation') is-invalid @enderror">
                @error('occupation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="monthlyIncome" class="form-label">Monthly Income</label>
                <select id="monthlyIncome" name="monthlyIncome" class="form-select @error('monthlyIncome') is-invalid @enderror">
                    <option value="">Select income band</option>
                    @foreach (P::INCOME_BANDS as $o)
                        <option value="{{ $o }}" @selected($val('monthlyIncome') === $o)>{{ $o }}</option>
                    @endforeach
                </select>
                @error('monthlyIncome') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('account.dashboard') }}" class="btn btn-ec-outline">Cancel</a>
        <button type="submit" class="btn btn-ec">Save Changes</button>
    </div>
</form>
@endsection
