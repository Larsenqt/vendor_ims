<x-app-layout>
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=DM+Mono:wght@400;500&display=swap');

    * { font-family: 'DM Sans', sans-serif; box-sizing: border-box; }

    :root {
        --ink:        #0f0f0f;
        --ink-soft:   #5a5a5a;
        --ink-muted:  #9a9a9a;
        --line:       #e8e8e8;
        --surface:    #f7f7f7;
        --white:      #ffffff;
        --accent:     #c0392b;
        --accent-soft:#fdf2f1;
        --green:      #1a7a4a;
        --green-soft: #f0f9f5;
        --amber:      #b45309;
        --amber-soft: #fffbeb;
        --blue:       #1d6fcf;
        --blue-soft:  #eff6ff;
    }

    body { background: var(--surface); }

    .cp-wrap {
        max-width: 960px;
        margin: 0 auto;
        padding: 40px 24px 80px;
    }

    /* ── NAV ── */
    .cp-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .cp-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 500;
        color: var(--ink-soft);
        text-decoration: none;
        transition: color .15s;
    }
    .cp-back:hover { color: var(--ink); }
    .cp-back svg { width: 15px; height: 15px; }

    /* ── PILL ── */
    .pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
    }
    .pill-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
    .pill-approved { background: var(--green-soft); color: var(--green); }
    .pill-approved .pill-dot { background: var(--green); }
    .pill-rejected { background: var(--accent-soft); color: var(--accent); }
    .pill-rejected .pill-dot { background: var(--accent); }
    .pill-pending  { background: var(--amber-soft); color: var(--amber); }
    .pill-pending  .pill-dot { background: var(--amber); }

    /* ── MAIN GRID ── */
    .cp-grid {
        display: grid;
        grid-template-columns: 1fr 272px;
        gap: 16px;
        align-items: start;
    }
    @media (max-width: 700px) { .cp-grid { grid-template-columns: 1fr; } }

    /* ── SHARED CARD ── */
    .card {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .card:last-child { margin-bottom: 0; }

    /* ── SECTION DIVIDER inside a card ── */
    .sec-divider {
        border: none;
        border-top: 1px solid var(--line);
        margin: 0;
    }

    /* ── CARD HEADER ── */
    .card-header {
        padding: 13px 20px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .card-header-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--ink-soft);
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .card-header-title svg { width: 13px; height: 13px; }

    /* ── HERO CONTENT ── */
    .hero-body { padding: 24px 24px 0; }
    .cp-req-id {
        font-size: 11px;
        font-family: 'DM Mono', monospace;
        color: var(--ink-muted);
        background: var(--surface);
        border: 1px solid var(--line);
        padding: 2px 8px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 10px;
    }
    .cp-title {
        font-size: 20px;
        font-weight: 600;
        color: var(--ink);
        letter-spacing: -.02em;
        line-height: 1.3;
        margin-bottom: 10px;
    }
    .cp-desc {
        font-size: 13.5px;
        color: var(--ink-soft);
        line-height: 1.7;
        white-space: pre-line;
    }
    .cp-meta-strip {
        display: flex;
        gap: 28px;
        flex-wrap: wrap;
        padding: 16px 24px;
    }
    .cp-meta-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--ink-muted);
        margin-bottom: 3px;
    }
    .cp-meta-value { font-size: 13px; font-weight: 500; color: var(--ink); }
    .cp-meta-value.green { color: var(--green); }

    /* ── REJECTION STRIP ── */
    .rejection-strip {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        padding: 14px 20px;
        background: var(--accent-soft);
        border-top: 1px solid #f5c2bc;
    }
    .rejection-strip svg { width: 14px; height: 14px; color: var(--accent); flex-shrink: 0; margin-top: 2px; }
    .rejection-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--accent); margin-bottom: 2px; }
    .rejection-text  { font-size: 13px; color: #7f1d1d; line-height: 1.5; }

    /* ── DOCUMENT SECTIONS ── */
    .doc-section-head {
        padding: 9px 20px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid var(--line);
    }
    .doc-section-head-blue  { background: #f0f6ff; }
    .doc-section-head-green { background: #f0fdf8; }
    .doc-section-head + .doc-section-head { border-top: 1px solid var(--line); }

    .doc-bar { width: 3px; height: 13px; border-radius: 2px; flex-shrink: 0; }
    .doc-bar-blue  { background: var(--blue); }
    .doc-bar-green { background: var(--green); }

    .doc-section-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        flex: 1;
    }
    .doc-section-label-blue  { color: var(--blue); }
    .doc-section-label-green { color: var(--green); }

    .doc-count {
        font-size: 10px;
        padding: 1px 7px;
        border-radius: 999px;
        font-family: 'DM Mono', monospace;
    }
    .doc-count-blue  { background: var(--blue-soft); color: var(--blue); }
    .doc-count-green { background: var(--green-soft); color: var(--green); }

    .doc-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 20px;
        border-bottom: 1px solid var(--line);
        transition: background .1s;
    }
    .doc-row:hover { background: var(--surface); }
    .doc-row-info { display: flex; align-items: center; gap: 10px; min-width: 0; }

    .doc-icon {
        width: 30px; height: 30px;
        border-radius: 7px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .doc-icon svg { width: 14px; height: 14px; }
    .doc-icon-blue  { background: var(--blue-soft); }
    .doc-icon-blue svg  { color: var(--blue); }
    .doc-icon-green { background: var(--green-soft); }
    .doc-icon-green svg { color: var(--green); }

    .doc-name { font-size: 13px; font-weight: 500; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 280px; }
    .doc-sub  { font-size: 11px; color: var(--ink-muted); margin-top: 1px; }

    .doc-actions { display: flex; gap: 5px; flex-shrink: 0; }
    .doc-btn {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 5px 10px; border-radius: 6px;
        font-size: 11px; font-weight: 500;
        text-decoration: none; transition: background .1s; white-space: nowrap;
    }
    .doc-btn svg { width: 11px; height: 11px; }
    .doc-btn-view { background: var(--blue-soft); color: var(--blue); }
    .doc-btn-view:hover { background: #dbeafe; }
    .doc-btn-dl   { background: var(--green-soft); color: var(--green); }
    .doc-btn-dl:hover   { background: #d1fae5; }

    .doc-empty { padding: 20px; text-align: center; font-size: 12px; color: var(--ink-muted); }

    /* ── SIDEBAR ── */
    /* vendor header row */
    .vendor-row { display: flex; align-items: center; gap: 10px; padding: 16px 20px; }
    .vendor-avatar {
        width: 38px; height: 38px;
        border-radius: 9px;
        background: var(--ink); color: #fff;
        font-size: 14px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .vendor-name { font-size: 13px; font-weight: 600; color: var(--ink); }
    .vendor-id   { font-size: 11px; color: var(--ink-muted); font-family: 'DM Mono', monospace; margin-top: 1px; }

    /* field rows stacked inside card */
    .field-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 20px;
        border-top: 1px solid var(--line);
    }
    .field-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--ink-muted); flex-shrink: 0; }
    .field-value { font-size: 12px; font-weight: 500; color: var(--ink); text-align: right; }
    .field-value.mono { font-family: 'DM Mono', monospace; font-size: 11px; }

    /* approver row */
    .approver-row { display: flex; align-items: center; gap: 10px; padding: 16px 20px; }
    .approver-avatar {
        width: 34px; height: 34px;
        border-radius: 7px;
        background: #ede9fe; color: #5b21b6;
        font-size: 13px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .approver-name  { font-size: 13px; font-weight: 600; color: var(--ink); }
    .approver-email { font-size: 11px; color: var(--ink-muted); }
    .approver-date  { padding: 0 20px 14px; font-size: 11px; color: var(--ink-muted); }

    .status-note { text-align: center; padding: 18px 20px; font-size: 12px; color: var(--ink-muted); }

    /* ── VERIFY FORMS ── */
    .verify-section { padding: 14px 16px; border-top: 1px solid var(--line); }
    .verify-section-approve { background: var(--green-soft); }
    .verify-section-reject  { background: var(--accent-soft); }

    .verify-title {
        font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em;
        margin-bottom: 10px; display: flex; align-items: center; gap: 5px;
    }
    .verify-title svg { width: 12px; height: 12px; }
    .verify-section-approve .verify-title { color: var(--green); }
    .verify-section-reject  .verify-title { color: var(--accent); }

    .vp-label { display: block; font-size: 10px; font-weight: 600; color: var(--ink-soft); margin-bottom: 5px; }
    .vp-input-file { display: block; width: 100%; font-size: 11px; color: var(--ink-soft); }
    .vp-input-file::file-selector-button {
        margin-right: 7px; padding: 4px 10px; border-radius: 5px;
        border: 1px solid #b6e5cf; background: var(--white);
        color: var(--green); font-size: 10px; font-weight: 600;
        cursor: pointer; font-family: 'DM Sans', sans-serif;
    }
    .vp-input-file::file-selector-button:hover { background: #d1fae5; }
    .vp-textarea {
        width: 100%; border: 1px solid #f5c2bc; border-radius: 7px;
        padding: 8px 10px; font-size: 12px; color: var(--ink);
        background: var(--white); resize: vertical; min-height: 68px;
        outline: none; font-family: 'DM Sans', sans-serif; transition: border-color .15s;
    }
    .vp-textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(192,57,43,.07); }

    .btn-submit {
        width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        margin-top: 10px; padding: 9px; border: none; border-radius: 7px;
        font-size: 12px; font-weight: 600; cursor: pointer;
        transition: opacity .15s, transform .1s; font-family: 'DM Sans', sans-serif;
    }
    .btn-submit:hover { opacity: .87; transform: translateY(-1px); }
    .btn-submit svg { width: 12px; height: 12px; }
    .btn-submit-approve { background: var(--green); color: #fff; }
    .btn-submit-reject  { background: var(--accent); color: #fff; }

    .mono { font-family: 'DM Mono', monospace; }
</style>

<div class="cp-wrap">

    {{-- Nav --}}
    <div class="cp-nav">
        <a href="{{ route('staff.cooperation.index') }}" class="cp-back">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            All Requests
        </a>
        <span class="pill
            @if($cooperation->status == 'approved') pill-approved
            @elseif($cooperation->status == 'rejected') pill-rejected
            @else pill-pending @endif">
            <span class="pill-dot"></span>
            {{ ucfirst($cooperation->status) }}
        </span>
    </div>

    @php
        $hasRequestFile  = $cooperation->request_file;
        $vendorExtraDocs = $cooperation->documents ? $cooperation->documents->where('nama_dokumen', '!=', 'Dokumen Persetujuan') : collect();
        $staffDocs       = $cooperation->documents ? $cooperation->documents->where('nama_dokumen', 'Dokumen Persetujuan') : collect();
        $vendorDocCount  = ($hasRequestFile ? 1 : 0) + $vendorExtraDocs->count();
    @endphp

    <div class="cp-grid">

        {{-- ── LEFT COLUMN ── --}}
        <div>

            {{-- CARD 1: Hero + meta + rejection (all in one) --}}
            <div class="card">
                {{-- Title & description --}}
                <div class="hero-body">
                    <div class="cp-req-id">#REQ-{{ str_pad($cooperation->id, 5, '0', STR_PAD_LEFT) }}</div>
                    <div class="cp-title">{{ $cooperation->judul_kerjasama }}</div>
                    <div class="cp-desc">{{ $cooperation->deskripsi }}</div>
                </div>

                {{-- Meta strip --}}
                <div class="cp-meta-strip">
                    <div>
                        <div class="cp-meta-label">Submitted</div>
                        <div class="cp-meta-value">{{ $cooperation->submitted_at ? $cooperation->submitted_at->format('d M Y, H:i') : '—' }}</div>
                    </div>
                    @if($cooperation->approved_at)
                    <div>
                        <div class="cp-meta-label">Approved</div>
                        <div class="cp-meta-value green">{{ $cooperation->approved_at->format('d M Y, H:i') }}</div>
                    </div>
                    @endif
                    @if($cooperation->vendor)
                    <div>
                        <div class="cp-meta-label">Vendor</div>
                        <div class="cp-meta-value">{{ $cooperation->vendor->nama_perusahaan }}</div>
                    </div>
                    @endif
                </div>

                {{-- Rejection reason — same card, colour strip at bottom --}}
                @if($cooperation->rejection_reason)
                <div class="rejection-strip">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div>
                        <div class="rejection-label">Rejection Reason</div>
                        <div class="rejection-text">{{ $cooperation->rejection_reason }}</div>
                    </div>
                </div>
                @endif
            </div>

            {{-- CARD 2: Documents (vendor + staff in one card, separated by section heads) --}}
            <div class="card">
                <div class="card-header">
                    <div class="card-header-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Documents
                    </div>
                </div>

                @if($vendorDocCount == 0 && $staffDocs->count() == 0)
                    <div class="doc-empty">No documents uploaded.</div>
                @else

                    {{-- Vendor section header --}}
                    @if($vendorDocCount > 0)
                    <div class="doc-section-head doc-section-head-blue">
                        <span class="doc-bar doc-bar-blue"></span>
                        <span class="doc-section-label doc-section-label-blue">Vendor Documents</span>
                        <span class="doc-count doc-count-blue">{{ $vendorDocCount }}</span>
                    </div>

                    @if($hasRequestFile)
                    <div class="doc-row">
                        <div class="doc-row-info">
                            <div class="doc-icon doc-icon-blue">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <div class="doc-name">{{ $cooperation->request_file_original_name ?? 'Request Document' }}</div>
                                <div class="doc-sub">Partnership request letter</div>
                            </div>
                        </div>
                        <div class="doc-actions">
                            <a href="{{ route('staff.request.view', $cooperation->id) }}" target="_blank" class="doc-btn doc-btn-view">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>View
                            </a>
                            <a href="{{ route('staff.request.download', $cooperation->id) }}" class="doc-btn doc-btn-dl">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>Download
                            </a>
                        </div>
                    </div>
                    @endif

                    @foreach($vendorExtraDocs as $doc)
                    <div class="doc-row">
                        <div class="doc-row-info">
                            <div class="doc-icon doc-icon-blue">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <div class="doc-name" title="{{ $doc->nama_dokumen }}">{{ $doc->nama_dokumen }}</div>
                                <div class="doc-sub">{{ $cooperation->vendor->nama_perusahaan }}</div>
                            </div>
                        </div>
                        <div class="doc-actions">
                            <a href="{{ route('staff.document.view', $doc->id) }}" target="_blank" class="doc-btn doc-btn-view">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>View
                            </a>
                            <a href="{{ route('staff.document.download', $doc->id) }}" class="doc-btn doc-btn-dl">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>Download
                            </a>
                        </div>
                    </div>
                    @endforeach
                    @endif

                    {{-- Staff section — flows straight into same card --}}
                    @if($staffDocs->count() > 0)
                    <div class="doc-section-head doc-section-head-green" style="border-top:1px solid var(--line)">
                        <span class="doc-bar doc-bar-green"></span>
                        <span class="doc-section-label doc-section-label-green">Staff Documents</span>
                        <span class="doc-count doc-count-green">{{ $staffDocs->count() }}</span>
                    </div>

                    @foreach($staffDocs as $doc)
                    <div class="doc-row" style="{{ $loop->last ? 'border-bottom:none' : '' }}">
                        <div class="doc-row-info">
                            <div class="doc-icon doc-icon-green">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <div class="doc-name">Approval Document</div>
                                <div class="doc-sub">Issued by staff · {{ $doc->created_at ? $doc->created_at->format('d M Y') : '' }}</div>
                            </div>
                        </div>
                        <div class="doc-actions">
                            <a href="{{ route('staff.document.view', $doc->id) }}" target="_blank" class="doc-btn doc-btn-view">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>View
                            </a>
                            <a href="{{ route('staff.document.download', $doc->id) }}" class="doc-btn doc-btn-dl">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>Download
                            </a>
                        </div>
                    </div>
                    @endforeach
                    @endif

                @endif
            </div>

        </div>{{-- end left --}}

        {{-- ── RIGHT COLUMN ── --}}
        <div>

            {{-- CARD 3: Vendor info + Approval info in one card --}}
            <div class="card" style="margin-bottom:16px">

                {{-- Vendor --}}
                <div class="card-header">
                    <div class="card-header-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Vendor
                    </div>
                </div>

                @if($cooperation->vendor)
                <div class="vendor-row">
                    <div class="vendor-avatar">{{ strtoupper(substr($cooperation->vendor->nama_perusahaan, 0, 1)) }}</div>
                    <div>
                        <div class="vendor-name">{{ $cooperation->vendor->nama_perusahaan }}</div>
                        <div class="vendor-id">VEN-{{ str_pad($cooperation->vendor->id, 5, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>

                <div class="field-row">
                    <span class="field-label">Verification</span>
                    <span class="pill" style="padding:3px 9px;font-size:10px
                        @if($cooperation->vendor->status_verifikasi == 'approved') ;background:var(--green-soft);color:var(--green)
                        @elseif($cooperation->vendor->status_verifikasi == 'pending') ;background:var(--amber-soft);color:var(--amber)
                        @else ;background:var(--accent-soft);color:var(--accent) @endif">
                        {{ ucfirst($cooperation->vendor->status_verifikasi) }}
                    </span>
                </div>
                <div class="field-row">
                    <span class="field-label">Location</span>
                    <span class="field-value">{{ $cooperation->vendor->kota ?? '—' }}@if($cooperation->vendor->country), {{ $cooperation->vendor->country }}@endif</span>
                </div>
                <div class="field-row">
                    <span class="field-label">NPWP</span>
                    <span class="field-value mono">{{ $cooperation->vendor->npwp ?? '—' }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Class</span>
                    <span class="field-value">{{ $cooperation->vendor->klasifikasi_vendor ?? '—' }}</span>
                </div>
                @if($cooperation->vendor->user)
                <div class="field-row" style="align-items:flex-start">
                    <span class="field-label">Contact</span>
                    <span class="field-value" style="text-align:right">
                        {{ $cooperation->vendor->user->name }}<br>
                        <span style="font-size:11px;color:var(--ink-muted)">{{ $cooperation->vendor->user->email }}</span>
                    </span>
                </div>
                @endif
                @else
                <div class="status-note">No vendor information.</div>
                @endif

                {{-- Divider between vendor & approval --}}
                <div style="height:1px;background:var(--line);margin-top:4px"></div>

                {{-- Approval section header --}}
                <div class="card-header" style="border-top:none;border-bottom:1px solid var(--line)">
                    <div class="card-header-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Approval
                    </div>
                </div>

                @if($cooperation->approver)
                <div class="approver-row">
                    <div class="approver-avatar">{{ strtoupper(substr($cooperation->approver->name, 0, 1)) }}</div>
                    <div>
                        <div class="approver-name">{{ $cooperation->approver->name }}</div>
                        <div class="approver-email">{{ $cooperation->approver->email }}</div>
                    </div>
                </div>
                <div class="approver-date">Approved {{ $cooperation->approved_at->format('d M Y, H:i') }}</div>
                @elseif($cooperation->status == 'pending')
                <div class="status-note">⏳ Awaiting approval</div>
                @elseif($cooperation->status == 'rejected')
                <div class="status-note">Request was rejected</div>
                @else
                <div class="status-note">No approver info.</div>
                @endif

            </div>{{-- end vendor+approval card --}}

            {{-- CARD 4: Actions (only if pending) — approve & reject in same card --}}
            @if($cooperation->status == 'pending')
            <div class="card">
                <div class="card-header">
                    <div class="card-header-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Actions
                    </div>
                </div>

                <div class="verify-section verify-section-approve">
                    <div class="verify-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Approve
                    </div>
                    <form action="{{ route('staff.cooperation.approve', $cooperation->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label class="vp-label">Approval Document <span style="color:var(--accent)">*</span></label>
                        <input type="file" name="dokumen" required class="vp-input-file">
                        <button type="submit" class="btn-submit btn-submit-approve">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Approve Request
                        </button>
                    </form>
                </div>

                <div class="verify-section verify-section-reject">
                    <div class="verify-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Reject
                    </div>
                    <form action="{{ route('staff.cooperation.reject', $cooperation->id) }}" method="POST">
                        @csrf
                        <label class="vp-label">Rejection Reason <span style="color:var(--accent)">*</span></label>
                        <textarea name="rejection_reason" rows="3" required placeholder="Provide reason for rejection…" class="vp-textarea"></textarea>
                        <button type="submit" class="btn-submit btn-submit-reject">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Reject Request
                        </button>
                    </form>
                </div>
            </div>
            @endif

        </div>{{-- end right --}}
    </div>

</div>
</x-app-layout>