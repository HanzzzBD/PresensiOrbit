window.ProfilePage = (function(){
    var state = {
        input: null,
        preview: null,
        hiddenRemove: null,
        btnChange: null,
        btnPick: null,
        btnRemove: null,
        defaultAvatar: null,
        currentAvatar: null,
        cropper: null,
        cropImg: null,
        $cropModal: null,
        btnApplyCrop: null
    };

    function ensureCropperLoaded(callback){
        if(window.Cropper){ callback(); return; }
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css';
        document.head.appendChild(link);
        var script = document.createElement('script');
        script.src = 'https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js';
        script.onload = callback;
        document.body.appendChild(script);
    }

    function openCropper(file){
        var url = URL.createObjectURL(file);
        state.cropImg.src = url;
        state.$cropModal.modal('show');
        ensureCropperLoaded(function(){
            if(state.cropper){ state.cropper.destroy(); }
            state.cropper = new window.Cropper(state.cropImg, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                background: false,
                responsive: true,
                checkOrientation: true
            });
        });
    }

    function bindInputChange(){
        if(!state.input) return;
        state.input.addEventListener('change', function(){
            var file = this.files && this.files[0];
            if(file){
                state.hiddenRemove.value = '0';
                if(state.btnRemove) {
                    state.btnRemove.classList.remove('active');
                    state.btnRemove.disabled = false;
                    state.btnRemove.innerHTML = '<i class="fas fa-trash mr-1"></i>Hapus';
                }
                openCropper(file);
            }
        });
    }

    function initButtons(){
        var ua = navigator.userAgent || '';
        var isMobile = /Android|iPhone|iPad|iPod/i.test(ua);

        if(state.btnChange){
            state.btnChange.addEventListener('click', function(){
                if(!state.input) return;
                if(isMobile){
                    try {
                        state.input.setAttribute('accept', 'image/*');
                        state.input.removeAttribute('capture');
                    } catch(e) {}
                }
                state.input.click();
            });
        }

        if(state.btnPick){
            state.btnPick.addEventListener('click', function(){
                if(!state.input) return;
                if(isMobile){
                    try {
                        state.input.setAttribute('accept', 'image/*');
                        state.input.setAttribute('capture', 'environment');
                    } catch(e) {}
                }
                state.input.click();
            });
        }

        if(state.btnRemove){
            state.btnRemove.addEventListener('click', function(){
                var isActive = this.classList.contains('active');
                if(!isActive){
                    // Set to default avatar and mark for removal
                    state.preview.src = state.defaultAvatar;
                    state.hiddenRemove.value = '1';
                    if(state.input) state.input.value = '';
                    this.classList.add('active');
                    this.innerHTML = '<i class="fas fa-undo mr-1"></i>Batal Hapus';
                } else {
                    // Cancel removal - restore current avatar
                    state.preview.src = state.currentAvatar;
                    state.hiddenRemove.value = '0';
                    this.classList.remove('active');
                    this.innerHTML = '<i class="fas fa-trash mr-1"></i>Hapus';
                }
            });
        }
    }

    function bindCropper(){
        state.cropImg = document.getElementById('cropImage');
        state.$cropModal = $('#cropModal');
        state.btnApplyCrop = document.getElementById('btnApplyCrop');
        bindInputChange();
        if(state.btnApplyCrop){
            state.btnApplyCrop.addEventListener('click', function(){
                if(!state.cropper) return;
                var canvas = state.cropper.getCroppedCanvas({
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high'
                });
                canvas.toBlob(function(blob){
                    if(!blob) return;
                    var croppedFile = new File([blob], 'avatar.jpg', { type: 'image/jpeg', lastModified: Date.now() });
                    var dt = new DataTransfer();
                    dt.items.add(croppedFile);
                    state.input.files = dt.files;
                    state.preview.src = URL.createObjectURL(croppedFile);
                    // Reset remove avatar flag when new image is selected
                    if(state.hiddenRemove) state.hiddenRemove.value = '0';
                    // Reset remove button state
                    if(state.btnRemove) {
                        state.btnRemove.classList.remove('active');
                        state.btnRemove.innerHTML = '<i class="fas fa-trash mr-1"></i>Hapus';
                    }
                    state.$cropModal.modal('hide');
                    state.cropper.destroy();
                    state.cropper = null;
                    state.cropImg.src = '';
                }, 'image/jpeg', 0.9);
            });
        }
    }

    function init(config){
        Object.assign(state, config || {});
        initButtons();
    }

    return {
        init: init,
        bindCropper: bindCropper
    };
})();


