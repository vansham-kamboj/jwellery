@extends('admin.layout')
@section('title', 'Homepage bullion section')
@section('crumbs', 'Homepage bullion section')

@section('content')
    <form method="post" action="{{ route('admin.homepage-bullion.update') }}" enctype="multipart/form-data" class="grid" style="gap:22px">
        @csrf @method('PUT')
        <div class="page-head">
            <div><h1>Homepage bullion section</h1><p class="muted">The dark “Gold &amp; silver bullion” block on the home page: photo on the left, wording, sizes, today’s prices and buttons on the right.</p></div>
            <button class="btn">Save</button>
        </div>

        <section class="card card-pad grid" style="gap:10px">
            <label class="check"><input type="checkbox" name="show" value="1" @checked(old('show', $b['show']))> <b>Show this section</b> on the home page</label>
            <span class="hint">Untick to hide the whole block without losing what you wrote.</span>
        </section>

        <div class="split">
            <section class="card card-pad grid" style="gap:16px">
                <h3>Wording</h3>
                <label class="field"><span>Small line above the headline</span><input type="text" name="label" maxlength="80" value="{{ old('label', $b['label']) }}"></label>
                <label class="field"><span>Headline</span><input type="text" name="title" maxlength="160" required value="{{ old('title', $b['title']) }}">@error('title')<span class="err">{{ $message }}</span>@enderror<span class="hint">Put words between *stars* to show them in italics.</span></label>
                <label class="field"><span>Paragraph</span><textarea name="text" rows="4" maxlength="600">{{ old('text', $b['text']) }}</textarea></label>

                <h3>Sizes list</h3>
                @for ($i = 0; $i < $rowCount; $i++)
                    @php $r = old('rows.'.$i, $b['rows'][$i] ?? ['name' => '', 'value' => '']); @endphp
                    <div class="form-grid">
                        <label class="field"><span>Line {{ $i + 1 }} — name</span><input type="text" name="rows[{{ $i }}][name]" maxlength="60" value="{{ $r['name'] }}" placeholder="Gold bars"></label>
                        <label class="field"><span>Line {{ $i + 1 }} — details</span><input type="text" name="rows[{{ $i }}][value]" maxlength="160" value="{{ $r['value'] }}" placeholder="1 g · 2.5 g · 5 g"></label>
                    </div>
                @endfor
                <span class="hint">Leave a line empty to hide it.</span>
            </section>

            <section class="card card-pad grid" style="gap:16px">
                <h3>Photo</h3>
                @if ($b['image'])
                    <img src="{{ asset('uploads/'.$b['image']) }}" alt="Current photo" style="width:100%;max-width:320px;border-radius:8px">
                @else
                    <p class="muted">Using the photo of a gold bar from the shop (automatic). Upload your own to replace it.</p>
                @endif
                <label class="field"><span>{{ $b['image'] ? 'Replace the photo' : 'Your own photo' }}</span><input type="file" name="image_file" data-max-mb="8" accept="image/jpeg,image/png,image/webp">@error('image_file')<span class="err">{{ $message }}</span>@enderror<span class="hint">Roughly square or slightly tall works best; it fills the left half. JPG, PNG or WebP, up to 8 MB.</span></label>
                @if ($b['image'])
                    <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove it and go back to the shop’s gold bar photo</label>
                @endif

                <h3>Prices block</h3>
                <label class="check"><input type="checkbox" name="show_rates" value="1" @checked(old('show_rates', $b['show_rates']))> Show today’s Gold and Silver price</label>
                <span class="hint">The prices come from <a href="{{ route('admin.settings.edit') }}">Settings → Gold &amp; silver</a> (live market price or the rates you type).</span>
                <label class="field"><span>Third column — title</span><input type="text" name="buy_title" maxlength="40" value="{{ old('buy_title', $b['buy_title']) }}" placeholder="We buy"></label>
                <label class="field"><span>Third column — main line</span><input type="text" name="buy_main" maxlength="80" value="{{ old('buy_main', $b['buy_main']) }}"></label>
                <label class="field"><span>Third column — small line</span><input type="text" name="buy_sub" maxlength="100" value="{{ old('buy_sub', $b['buy_sub']) }}"></label>
                <span class="hint">Leave the third column’s title empty to hide that column.</span>
            </section>
        </div>

        <section class="card card-pad grid" style="gap:16px">
            <h3>Buttons</h3>
            <div class="form-grid">
                <label class="field"><span>Button 1 — text</span><input type="text" name="button1_label" maxlength="40" value="{{ old('button1_label', $b['button1_label']) }}"></label>
                <label class="field"><span>Button 1 — WhatsApp message it sends</span><input type="text" name="button1_message" maxlength="300" value="{{ old('button1_message', $b['button1_message']) }}"></label>
                <label class="field"><span>Button 2 — text</span><input type="text" name="button2_label" maxlength="40" value="{{ old('button2_label', $b['button2_label']) }}"></label>
                <label class="field"><span>Button 2 — goes to</span><input type="text" name="button2_link" maxlength="300" value="{{ old('button2_link', $b['button2_link']) }}" placeholder="#/shop/bullion">@error('button2_link')<span class="err">{{ $message }}</span>@enderror</label>
            </div>
            <span class="hint">Button 1 opens WhatsApp with the message. Button 2 goes to the page you give (leave empty for the gold &amp; silver shop page). Leave a button’s text empty to hide it.</span>
        </section>

        <div class="form-actions"><button class="btn">Save</button></div>
    </form>

    <form method="post" action="{{ route('admin.homepage-bullion.reset') }}" data-confirm="Go back to the original wording and photo? What you wrote here will be lost.">@csrf<button class="btn ghost">Go back to the original wording</button></form>
@endsection
