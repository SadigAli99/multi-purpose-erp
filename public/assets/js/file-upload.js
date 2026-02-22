/**
 * FileUpload.js - File upload component
 * Drag & Drop, Preview, Progress bar
 */

class FileUpload {
    constructor(container, options = {}) {
        this.container = typeof container === 'string'
            ? document.querySelector(container)
            : container;

        if (!this.container) {
            console.error('FileUpload: Container tapılmadı');
            return;
        }

        this.options = {
            multiple: true,
            maxSize: 10 * 1024 * 1024, // 10MB
            maxFiles: 10,
            acceptedTypes: null,
            uploadUrl: null,
            autoUpload: true,
            showPreview: true,
            onSelect: null,
            onUpload: null,
            onProgress: null,
            onComplete: null,
            onError: null,
            onRemove: null,
            ...options
        };

        this.files = [];
        this.init();
    }

    init() {
        this.dropzone = this.container.querySelector('.file-dropzone');
        this.input = this.container.querySelector('input[type="file"]');
        this.fileList = this.container.querySelector('.file-list');

        if (!this.dropzone || !this.input) {
            console.error('FileUpload: Dropzone və ya input tapılmadı');
            return;
        }

        // Set input attributes
        if (this.options.multiple) {
            this.input.setAttribute('multiple', '');
        }
        if (this.options.acceptedTypes) {
            this.input.setAttribute('accept', this.options.acceptedTypes.join(','));
        }

        this.bindEvents();
    }

    bindEvents() {
        // Click to upload
        this.dropzone.addEventListener('click', () => this.input.click());

        // File input change
        this.input.addEventListener('change', (e) => {
            this.handleFiles(e.target.files);
            this.input.value = '';
        });

        // Drag & Drop
        this.dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.dropzone.classList.add('dragover');
        });

        this.dropzone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.dropzone.classList.remove('dragover');
        });

        this.dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.dropzone.classList.remove('dragover');
            this.handleFiles(e.dataTransfer.files);
        });
    }

    handleFiles(fileList) {
        const files = Array.from(fileList);

        // Max files check
        if (this.files.length + files.length > this.options.maxFiles) {
            this.showError(`Maximum ${this.options.maxFiles} fayl yükləyə bilərsiniz`);
            return;
        }

        files.forEach(file => {
            // Size check
            if (file.size > this.options.maxSize) {
                this.showError(`${file.name} çox böyükdür. Maximum: ${this.formatSize(this.options.maxSize)}`);
                return;
            }

            // Type check
            if (this.options.acceptedTypes && !this.isAcceptedType(file)) {
                this.showError(`${file.name} icazə verilən format deyil`);
                return;
            }

            const fileObj = {
                id: this.generateId(),
                file: file,
                name: file.name,
                size: file.size,
                type: file.type,
                progress: 0,
                status: 'pending',
                preview: null,
                xhr: null
            };

            this.files.push(fileObj);
            this.renderFileItem(fileObj);
            this.loadPreview(fileObj);

            if (this.options.onSelect) {
                this.options.onSelect(fileObj, this.files);
            }

            if (this.options.autoUpload) {
                this.uploadFile(fileObj);
            }
        });
    }

    loadPreview(fileObj) {
        if (!this.options.showPreview || !fileObj.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            fileObj.preview = e.target.result;
            this.updateFileItem(fileObj);
        };
        reader.readAsDataURL(fileObj.file);
    }

    renderFileItem(fileObj) {
        const item = document.createElement('div');
        item.className = 'file-item';
        item.dataset.id = fileObj.id;

        item.innerHTML = `
            <div class="file-preview ${this.getFileTypeClass(fileObj.type, fileObj.name)}">
                ${fileObj.preview
                ? `<img src="${fileObj.preview}" alt="${fileObj.name}">`
                : `<span class="file-preview-icon">${this.getFileIcon(fileObj.type)}</span>`
            }
            </div>
            <div class="file-info">
                <div class="file-name" title="${fileObj.name}">${fileObj.name}</div>
                <div class="file-meta">
                    <span class="file-size">${this.formatSize(fileObj.size)}</span>
                    <span class="file-status"></span>
                </div>
            </div>
            <div class="file-progress" style="display: none;">
                <div class="file-progress-bar">
                    <div class="file-progress-fill"></div>
                </div>
                <div class="file-progress-text">
                    <span class="progress-percent">0%</span>
                </div>
            </div>
            <div class="file-actions">
                <button type="button" class="file-action-btn delete" title="Sil">
                    <i data-lucide="x"></i>
                </button>
            </div>
        `;

        // Delete button
        item.querySelector('.delete').addEventListener('click', () => {
            this.removeFile(fileObj.id);
        });

        this.fileList.appendChild(item);

        // Initialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    updateFileItem(fileObj) {
        const item = this.fileList.querySelector(`[data-id="${fileObj.id}"]`);
        if (!item) return;

        // Update preview
        if (fileObj.preview) {
            const preview = item.querySelector('.file-preview');
            preview.innerHTML = `<img src="${fileObj.preview}" alt="${fileObj.name}">`;
        }

        // Update progress
        const progressWrap = item.querySelector('.file-progress');
        const progressFill = item.querySelector('.file-progress-fill');
        const progressPercent = item.querySelector('.progress-percent');
        const fileInfo = item.querySelector('.file-info');
        const fileStatus = item.querySelector('.file-status');

        if (fileObj.status === 'uploading') {
            item.classList.add('uploading');
            item.classList.remove('success', 'error');
            progressWrap.style.display = 'block';
            fileInfo.style.display = 'none';
            progressFill.style.width = `${fileObj.progress}%`;
            progressPercent.textContent = `${fileObj.progress}%`;
        } else if (fileObj.status === 'success') {
            item.classList.remove('uploading', 'error');
            item.classList.add('success');
            progressWrap.style.display = 'none';
            fileInfo.style.display = 'block';
            fileStatus.className = 'file-status success';
            fileStatus.innerHTML = '<i data-lucide="check"></i> Yükləndi';
            if (typeof lucide !== 'undefined') lucide.createIcons();
        } else if (fileObj.status === 'error') {
            item.classList.remove('uploading', 'success');
            item.classList.add('error');
            progressWrap.style.display = 'none';
            fileInfo.style.display = 'block';
            fileStatus.className = 'file-status error';
            fileStatus.textContent = 'Xəta';
        }
    }

    uploadFile(fileObj) {
        fileObj.status = 'uploading';
        this.updateFileItem(fileObj);

        if (this.options.uploadUrl) {
            this.uploadReal(fileObj);
        } else {
            this.uploadSimulated(fileObj);
        }
    }

    uploadReal(fileObj) {
        const xhr = new XMLHttpRequest();
        const formData = new FormData();
        formData.append('file', fileObj.file);

        fileObj.xhr = xhr;

        xhr.upload.addEventListener('progress', (e) => {
            if (e.lengthComputable) {
                fileObj.progress = Math.round((e.loaded / e.total) * 100);
                this.updateFileItem(fileObj);
                if (this.options.onProgress) {
                    this.options.onProgress(fileObj, this.files);
                }
            }
        });

        xhr.addEventListener('load', () => {
            if (xhr.status >= 200 && xhr.status < 300) {
                fileObj.status = 'success';
                fileObj.progress = 100;
                fileObj.response = xhr.response;
                if (this.options.onComplete) {
                    this.options.onComplete(fileObj, this.files);
                }
            } else {
                fileObj.status = 'error';
                fileObj.error = xhr.statusText;
                if (this.options.onError) {
                    this.options.onError(fileObj, xhr.statusText);
                }
            }
            this.updateFileItem(fileObj);
        });

        xhr.addEventListener('error', () => {
            fileObj.status = 'error';
            fileObj.error = 'Şəbəkə xətası';
            this.updateFileItem(fileObj);
            if (this.options.onError) {
                this.options.onError(fileObj, 'Şəbəkə xətası');
            }
        });

        xhr.open('POST', this.options.uploadUrl);
        xhr.send(formData);

        if (this.options.onUpload) {
            this.options.onUpload(fileObj, this.files);
        }
    }

    uploadSimulated(fileObj) {
        const duration = 1500 + Math.random() * 1500;
        const startTime = Date.now();

        const updateProgress = () => {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(Math.round((elapsed / duration) * 100), 100);

            fileObj.progress = progress;
            this.updateFileItem(fileObj);

            if (this.options.onProgress) {
                this.options.onProgress(fileObj, this.files);
            }

            if (progress < 100) {
                requestAnimationFrame(updateProgress);
            } else {
                fileObj.status = 'success';
                this.updateFileItem(fileObj);
                if (this.options.onComplete) {
                    this.options.onComplete(fileObj, this.files);
                }
            }
        };

        requestAnimationFrame(updateProgress);

        if (this.options.onUpload) {
            this.options.onUpload(fileObj, this.files);
        }
    }

    removeFile(id) {
        const fileObj = this.files.find(f => f.id === id);
        if (!fileObj) return;

        // Cancel upload if in progress
        if (fileObj.xhr) {
            fileObj.xhr.abort();
        }

        // Remove from array
        this.files = this.files.filter(f => f.id !== id);

        // Remove from DOM with animation
        const item = this.fileList.querySelector(`[data-id="${id}"]`);
        if (item) {
            item.style.opacity = '0';
            item.style.transform = 'translateX(20px)';
            setTimeout(() => item.remove(), 200);
        }

        if (this.options.onRemove) {
            this.options.onRemove(fileObj, this.files);
        }
    }

    // Helpers
    generateId() {
        return 'file_' + Math.random().toString(36).substr(2, 9);
    }

    formatSize(bytes) {
        if (bytes === 0) return '0 B';
        const k = 1024;
        const sizes = ['B', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }

    isAcceptedType(file) {
        if (!this.options.acceptedTypes) return true;

        return this.options.acceptedTypes.some(type => {
            if (type.startsWith('.')) {
                return file.name.toLowerCase().endsWith(type.toLowerCase());
            }
            if (type.endsWith('/*')) {
                return file.type.startsWith(type.replace('/*', '/'));
            }
            return file.type === type;
        });
    }

    getFileTypeClass(mimeType, fileName) {
        if (mimeType.startsWith('image/')) return 'file-image';
        if (mimeType === 'application/pdf') return 'file-pdf';
        if (mimeType.includes('word') || fileName?.endsWith('.docx')) return 'file-doc';
        if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return 'file-xls';
        if (mimeType.includes('zip') || mimeType.includes('archive')) return 'file-zip';
        if (mimeType.startsWith('video/')) return 'file-video';
        if (mimeType.startsWith('audio/')) return 'file-audio';
        return 'file-default';
    }

    getFileIcon(mimeType) {
        return `<i data-lucide="file"></i>`;
    }

    showError(message) {
        if (typeof showToast === 'function') {
            showToast(message, 'error');
        } else {
            alert(message);
        }
    }

    // Public API
    getFiles() {
        return this.files;
    }

    getSuccessfulFiles() {
        return this.files.filter(f => f.status === 'success');
    }

    clear() {
        this.files.forEach(f => {
            if (f.xhr) f.xhr.abort();
        });
        this.files = [];
        this.fileList.innerHTML = '';
    }

    upload() {
        this.files.filter(f => f.status === 'pending').forEach(f => {
            this.uploadFile(f);
        });
    }
}

/**
 * Auto-init file uploads
 */
function initFileUploads() {
    document.querySelectorAll('[data-file-upload]').forEach(container => {
        // Skip if already initialized
        if (container.dataset.initialized) return;
        container.dataset.initialized = 'true';

        const options = {};

        if (container.dataset.multiple === 'false') options.multiple = false;
        if (container.dataset.accept) options.acceptedTypes = container.dataset.accept.split(',');
        if (container.dataset.maxSize) options.maxSize = parseInt(container.dataset.maxSize);
        if (container.dataset.maxFiles) options.maxFiles = parseInt(container.dataset.maxFiles);
        if (container.dataset.uploadUrl) options.uploadUrl = container.dataset.uploadUrl;
        if (container.dataset.autoUpload === 'false') options.autoUpload = false;

        new FileUpload(container, options);
    });
}

// Export
window.FileUpload = FileUpload;
window.initFileUploads = initFileUploads;
