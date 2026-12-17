@extends('layouts.admin.master')
@section('title', $page->title.' Sections')
@section('breadcrumb_parent', 'Pages')
@section('breadcrumb_current', $page->title)

@section('content')
<div class="card">
    <div class="card-header card-no-border d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-0">{{ $page->title }} — Sections</h4>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-light" href="{{ route('admin.pages.index') }}">Back to Pages</a>
            @if($isHome ?? false)
                @unless($hasHeroBanner)
                    <form method="POST" action="{{ route('admin.pages.sections.store-hero', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Hero Banner</button>
                    </form>
                @endunless
                @unless($hasOurApproach)
                    <form method="POST" action="{{ route('admin.pages.sections.store-our-approach', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Our Approach</button>
                    </form>
                @endunless
                @unless($hasRoofingExpertise)
                    <form method="POST" action="{{ route('admin.pages.sections.store-roofing-expertise', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Roofing Expertise</button>
                    </form>
                @endunless
                @unless($hasPropertyDamage)
                    <form method="POST" action="{{ route('admin.pages.sections.store-property-damage', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Property Damage &amp; Restoration</button>
                    </form>
                @endunless
                @unless($hasWhySanSouci)
                    <form method="POST" action="{{ route('admin.pages.sections.store-why-san-souci', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Why San Souci</button>
                    </form>
                @endunless
                @unless($hasBeyondTheRoof)
                    <form method="POST" action="{{ route('admin.pages.sections.store-beyond-the-roof', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Beyond the Roof</button>
                    </form>
                @endunless
                @unless($hasSelectedWork)
                    <form method="POST" action="{{ route('admin.pages.sections.store-selected-work', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Selected Work</button>
                    </form>
                @endunless
                @unless($hasHowProjectsWork)
                    <form method="POST" action="{{ route('admin.pages.sections.store-how-projects-work', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add How Projects Work</button>
                    </form>
                @endunless
            @endif
            @if($isRoofing ?? false)
                @unless($hasRoofingHero)
                    <form method="POST" action="{{ route('admin.pages.sections.store-roofing-hero', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Page Hero</button>
                    </form>
                @endunless
                @unless($hasRoofingListings)
                    <form method="POST" action="{{ route('admin.pages.sections.store-roofing-listings', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Roofing Listings</button>
                    </form>
                @endunless
                @unless($hasRoofingProjects)
                    <form method="POST" action="{{ route('admin.pages.sections.store-roofing-projects', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Roofing Projects</button>
                    </form>
                @endunless
                @unless($hasRoofingFaq)
                    <form method="POST" action="{{ route('admin.pages.sections.store-roofing-faq', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Questions</button>
                    </form>
                @endunless
                @unless($hasRoofingCta)
                    <form method="POST" action="{{ route('admin.pages.sections.store-roofing-cta', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Estimate CTA</button>
                    </form>
                @endunless
            @endif
            @if($isRestoration ?? false)
                @unless($hasRestorationHero)
                    <form method="POST" action="{{ route('admin.pages.sections.store-restoration-hero', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Page Hero</button>
                    </form>
                @endunless
                @unless($hasRestorationListings)
                    <form method="POST" action="{{ route('admin.pages.sections.store-restoration-listings', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Service Listings</button>
                    </form>
                @endunless
                @unless($hasRestorationCta)
                    <form method="POST" action="{{ route('admin.pages.sections.store-restoration-cta', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Estimate CTA</button>
                    </form>
                @endunless
            @endif
            @if($isOurWork ?? false)
                @unless($hasOurWorkHero)
                    <form method="POST" action="{{ route('admin.pages.sections.store-our-work-hero', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Page Hero</button>
                    </form>
                @endunless
                @unless($hasOurWorkCommercial)
                    <form method="POST" action="{{ route('admin.pages.sections.store-our-work-commercial', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Commercial Story</button>
                    </form>
                @endunless
                @unless($hasOurWorkBarn)
                    <form method="POST" action="{{ route('admin.pages.sections.store-our-work-barn', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Barn Story</button>
                    </form>
                @endunless
                @unless($hasOurWorkGallery)
                    <form method="POST" action="{{ route('admin.pages.sections.store-our-work-gallery', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Project Gallery</button>
                    </form>
                @endunless
            @endif
            @if($isAbout ?? false)
                @unless($hasAboutHero)
                    <form method="POST" action="{{ route('admin.pages.sections.store-about-hero', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Page Hero</button>
                    </form>
                @endunless
                @unless($hasAboutIntro)
                    <form method="POST" action="{{ route('admin.pages.sections.store-about-intro', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Who We Are</button>
                    </form>
                @endunless
                @unless($hasAboutValues)
                    <form method="POST" action="{{ route('admin.pages.sections.store-about-values', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Values</button>
                    </form>
                @endunless
                @unless($hasAboutLogo)
                    <form method="POST" action="{{ route('admin.pages.sections.store-about-logo', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Logo Band</button>
                    </form>
                @endunless
            @endif
            @if($isContact ?? false)
                @unless($hasContactIntro)
                    <form method="POST" action="{{ route('admin.pages.sections.store-contact-intro', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Contact Intro</button>
                    </form>
                @endunless
            @endif
            @if($isRepeatedSections ?? false)
                @unless($hasRequestEstimate)
                    <form method="POST" action="{{ route('admin.pages.sections.store-request-estimate', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Request an Estimate</button>
                    </form>
                @endunless
            @endif
            @if($isDefaultTemplate ?? false)
                @unless($hasDefaultHero)
                    <form method="POST" action="{{ route('admin.pages.sections.store-default-hero', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Hero Banner</button>
                    </form>
                @endunless
                @unless($hasPageBody)
                    <form method="POST" action="{{ route('admin.pages.sections.store-page-body', $page) }}">
                        @csrf
                        <button class="btn btn-success" type="submit">Add Page Content</button>
                    </form>
                @endunless
            @endif
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="list-product">
            <div class="table-responsive custom-scrollbar">
                <table class="table cms-listing-table align-middle" data-empty="No sections yet.">
                    <thead>
                        <tr>
                            <th>Section</th>
                            <th>Type</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="no-sort text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sections as $section)
                            <tr>
                                <td class="fw-semibold">{{ $section->name }}</td>
                                <td><code>{{ $section->type }}</code></td>
                                <td>{{ $section->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $section->status === 'active' ? 'badge-light-success' : 'badge-light-danger' }}">
                                        {{ ucfirst($section->status) }}
                                    </span>
                                </td>
                                <td data-order="{{ $section->updated_at?->timestamp }}">{{ $section->updated_at?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-primary" href="{{ route('admin.pages.sections.edit', [$page, $section]) }}">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('screens.admin.partials.listing-scripts')
@endsection
