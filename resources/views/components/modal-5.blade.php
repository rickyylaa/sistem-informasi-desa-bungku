<div class="modal fade" id="{{ $target }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="{{ $target }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered {{ $size }}"">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $target }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
