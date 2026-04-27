// ===================================================================
// UPLOAD GEOJSON HANDLER
// File: public/js/upload-geojson-handler.js
// ===================================================================

// Handle file input change untuk preview
document.getElementById('geojson_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (file) {
        // Update label
        const label = document.querySelector('.custom-file-label');
        label.textContent = file.name;
        
        // Preview file content
        const reader = new FileReader();
        reader.onload = function(event) {
            try {
                const data = JSON.parse(event.target.result);
                
                // Validate basic structure
                if (data.type === 'FeatureCollection' && Array.isArray(data.features)) {
                    const previewArea = document.getElementById('preview-area');
                    const preview = document.getElementById('geojson-preview');
                    
                    // Show preview with limited data
                    const previewData = {
                        ...data,
                        features: data.features.slice(0, 3) // Only show first 3 features
                    };
                    
                    if (data.features.length > 3) {
                        previewData.features.push({
                            "note": `... dan ${data.features.length - 3} data lainnya`
                        });
                    }
                    
                    preview.textContent = JSON.stringify(previewData, null, 2);
                    previewArea.style.display = 'block';
                    
                    // Show success indicator
                    showNotification(`✓ File valid dengan ${data.features.length} data`);
                } else {
                    throw new Error('Format GeoJSON tidak valid');
                }
            } catch (err) {
                showError('File tidak valid: ' + err.message);
                document.getElementById('preview-area').style.display = 'none';
            }
        };
        
        reader.readAsText(file);
    }
});

// Handle form submit untuk upload
document.getElementById('uploadGeoJSONForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('geojson_file');
    const file = fileInput.files[0];
    
    if (!file) {
        showError('Pilih file terlebih dahulu');
        return;
    }
    
    const formData = new FormData();
    formData.append('geojson_file', file);
    
    // Disable button
    const uploadBtn = document.getElementById('uploadBtn');
    const originalBtnText = uploadBtn.innerHTML;
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload...';
    
    showLoading();
    
    fetch('/peta/uploadGeoJSON', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        hideLoading();
        uploadBtn.disabled = false;
        uploadBtn.innerHTML = originalBtnText;
        
        if (result.success) {
            // Show detailed result
            let message = result.message;
            
            if (result.data.errors && result.data.errors.length > 0) {
                message += '\n\nPeringatan:\n' + result.data.errors.slice(0, 5).join('\n');
                
                if (result.data.errors.length > 5) {
                    message += `\n... dan ${result.data.errors.length - 5} error lainnya`;
                }
            }
            
            // Close modal
            $('#uploadGeoJSONModal').modal('hide');
            
            // Reset form
            document.getElementById('uploadGeoJSONForm').reset();
            document.querySelector('.custom-file-label').textContent = 'Pilih file...';
            document.getElementById('preview-area').style.display = 'none';
            
            // Reload map data
            loadCrimeData(currentCrimeType, currentWilayah);
            updateStatistics();
            
            // Show success notification
            showSuccessNotification(message);
            
            // Show detailed info in console
            console.log('Upload result:', result);
        } else {
            showError(result.message || 'Gagal upload file');
        }
    })
    .catch(error => {
        hideLoading();
        uploadBtn.disabled = false;
        uploadBtn.innerHTML = originalBtnText;
        showError('Error: ' + error.message);
    });
});

// Reset modal when closed
$('#uploadGeoJSONModal').on('hidden.bs.modal', function() {
    document.getElementById('uploadGeoJSONForm').reset();
    document.querySelector('.custom-file-label').textContent = 'Pilih file...';
    document.getElementById('preview-area').style.display = 'none';
});