<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Template Editor - Barangay Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .header-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .template-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            transition: transform 0.2s ease;
        }
        
        .template-card:hover {
            transform: translateY(-2px);
        }
        
        .certificate-preview {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            min-height: 800px;
        }
        
        .editable {
            transition: all 0.3s ease;
            border-radius: 4px;
            position: relative;
        }
        
        .editable:hover {
            background-color: #f8f9fa !important;
        }
        
        .editable[contenteditable="true"] {
            background-color: #fff3cd !important;
            border: 2px dashed #007bff !important;
            padding: 4px 8px !important;
            cursor: text !important;
            outline: none;
        }
        
        .editable[contenteditable="true"]:focus {
            background-color: #e7f3ff !important;
            border: 2px solid #007bff !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .template-selector {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .edit-mode-bar {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        
        .btn-edit-mode {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            border: none;
            color: white;
        }
        
        .btn-save-template {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            color: white;
        }
        
        .btn-reset-template {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            border: none;
            color: white;
        }
        
        .template-info {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 1rem;
            border-radius: 0 8px 8px 0;
        }
        
        .certificate-actions {
            position: sticky;
            top: 20px;
            z-index: 100;
        }
        
        .dynamic-field {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
            color: #1976d2;
        }
        
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
        }
        
        .custom-toast {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border: none;
        }
        
        @media print {
            .no-print, .template-selector, .certificate-actions, .edit-mode-bar {
                display: none !important;
            }
            
            .certificate-preview {
                box-shadow: none;
                padding: 0;
            }
            
            .editable {
                background: transparent !important;
                border: none !important;
                padding: 0 !important;
            }
        }
        
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 2rem;
        }
        
        .template-stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            padding: 1rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-bar">
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fas fa-certificate fa-2x me-3"></i>
                    <div>
                        <h3 class="mb-0">Certificate Template Editor</h3>
                        <p class="mb-0 opacity-75">Customize and manage all certificate templates</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light btn-sm" onclick="exportTemplates()">
                        <i class="fas fa-download me-1"></i> Export Templates
                    </button>
                    <button class="btn btn-light btn-sm" onclick="importTemplates()">
                        <i class="fas fa-upload me-1"></i> Import Templates
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Left Panel - Template Selection -->
            <div class="col-md-4">
                <!-- Template Selector -->
                <div class="template-selector mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-list me-2"></i>Select Certificate Type
                    </h5>
                    
                    <select id="certificateTypeSelect" class="form-select mb-3" onchange="loadTemplate()">
                        <option value="">Choose a certificate type...</option>
                        <option value="Certificate of Residency">Certificate of Residency</option>
                        <option value="Certificate of Indigency">Certificate of Indigency</option>
                        <option value="Barangay Clearance">Barangay Clearance</option>
                        <option value="Barangay Certification">Barangay Certification</option>
                        <option value="Business Permit">Business Permit</option>        
                    </select>
                    
                    <div id="templateInfo" class="template-info d-none">
                        <h6><i class="fas fa-info-circle me-2"></i>Template Information</h6>
                        <p class="mb-1"><strong>Type:</strong> <span id="currentTemplateType">-</span></p>
                        <p class="mb-1"><strong>Status:</strong> <span id="templateStatus" class="status-badge">-</span></p>
                        <p class="mb-0"><strong>Last Modified:</strong> <span id="lastModified">-</span></p>
                    </div>
                </div>

                <!-- Template Statistics -->
                <div class="template-stats mb-4">
                    <h6 class="mb-3"><i class="fas fa-chart-bar me-2"></i>Template Statistics</h6>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="h4 mb-0" id="totalTemplates">0</div>
                            <small>Custom Templates</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-0" id="defaultTemplates">8</div>
                            <small>Default Templates</small>
                        </div>
                    </div>
                </div>

                <!-- Sample Data Panel -->
                <div class="template-card p-3">
                    <h6 class="mb-3"><i class="fas fa-user me-2"></i>Sample Data for Preview</h6>
                    <div class="mb-3">
                        <label class="form-label">Resident Name</label>
                        <input type="text" id="sampleName" class="form-control" value="Juan Dela Cruz" onchange="updatePreview()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Purpose</label>
                        <input type="text" id="samplePurpose" class="form-control" value="Employment purposes" onchange="updatePreview()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Signatory</label>
                        <input type="text" id="sampleSignatory" class="form-control" value="Hon. Maria Santos" onchange="updatePreview()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" id="sampleDate" class="form-control" onchange="updatePreview()">
                    </div>
                </div>
            </div>

            <!-- Right Panel - Certificate Preview and Editor -->
            <div class="col-md-8">
                <!-- Certificate Actions -->
                <div class="certificate-actions mb-4">
                    <div class="template-card p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <button id="editModeBtn" class="btn btn-edit-mode" onclick="toggleEditMode()">
                                    <i class="fas fa-edit me-1"></i> Edit Template
                                </button>
                                <button id="saveModeBtn" class="btn btn-save-template d-none" onclick="saveTemplate()">
                                    <i class="fas fa-save me-1"></i> Save Changes
                                </button>
                                <button id="cancelModeBtn" class="btn btn-secondary d-none" onclick="cancelEdit()">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-outline-primary btn-sm" onclick="previewPrint()">
                                    <i class="fas fa-print me-1"></i> Print Preview
                                </button>
                                <button class="btn btn-reset-template btn-sm" onclick="resetTemplate()">
                                    <i class="fas fa-undo me-1"></i> Reset to Default
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Mode Instructions -->
                <div id="editInstructions" class="edit-mode-bar d-none">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit me-3"></i>
                        <div>
                            <strong>Edit Mode Active:</strong> Click on any text to edit it. Changes will be saved permanently for this certificate type.
                            <br>
                            <small>Dynamic fields (highlighted in blue) will be automatically replaced with actual data when certificates are generated.</small>
                        </div>
                    </div>
                </div>

                <!-- Loading Spinner -->
                <div class="loading-spinner" id="loadingSpinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading template...</p>
                </div>

                <!-- Certificate Preview -->
                <div id="certificateContainer" class="d-none">
                    <div class="certificate-preview" id="certificatePreview">
                        <!-- Certificate content will be loaded here -->
                    </div>
                </div>

                <!-- No Template Selected Message -->
                <div id="noTemplateMessage" class="text-center py-5">
                    <i class="fas fa-certificate fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Select a Certificate Type</h4>
                    <p class="text-muted">Choose a certificate type from the dropdown to start editing its template.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container">
        <div id="successToast" class="toast custom-toast" role="alert">
            <div class="toast-header bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="successToastBody">
                Template saved successfully!
            </div>
        </div>
        
        <div id="errorToast" class="toast custom-toast" role="alert">
            <div class="toast-header bg-danger text-white">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong class="me-auto">Error</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="errorToastBody">
                An error occurred!
            </div>
        </div>
    </div>

    <!-- Hidden file input for template import -->
    <input type="file" id="templateFileInput" accept=".json" style="display: none;" onchange="handleTemplateImport(event)">


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global variables
        let certificateTemplates = {};
        let currentCertificateType = '';
        let isEditMode = false;
        let originalTemplate = '';

        // Certificate types and their default content
        const certificateTypes = {
            'Certificate of Residency': 'THIS IS TO FURTHER CERTIFY that the above-named person is a bonafide resident of this barangay and has been residing here for a considerable period of time.',
            'Certificate of Indigency': 'THIS IS TO FURTHER CERTIFY that the above-named person belongs to the indigent family of this barangay and is in need of financial assistance.',
            'Barangay Clearance': 'THIS IS TO FURTHER CERTIFY that as far as this Office is concerned as of this date, the above named person has no criminal record or pending charge for any violation or infraction of rules or regulations, ordinances and laws.',
            'Barangay Certification': 'THIS CERTIFICATION is issued to attest to the good moral character and standing of the above-named person in this community.',
            'Business Permit': 'THIS IS TO CERTIFY that the above-named business establishment has complied with all barangay requirements and is hereby permitted to operate within this jurisdiction.',
            'Certificate of Good Moral': 'THIS IS TO CERTIFY that the above-named person is of good moral character and standing in this community.',
            'Certificate of Employment': 'THIS IS TO CERTIFY that the above-named person is employed within this barangay jurisdiction.',
            'Certificate of Income': 'THIS IS TO CERTIFY the monthly/annual income of the above-named person as declared to this office.'
        };

        // Initialize the application
        document.addEventListener("DOMContentLoaded", function() {
            loadSavedTemplates();
            initializeSampleData();
            updateTemplateStats();
        });

        // Load saved templates from memory storage
        function loadSavedTemplates() {
            // Simulate loading from storage - in real app, this would load from database
            try {
                const saved = localStorage.getItem('certificateTemplates');
                if (saved) {
                    certificateTemplates = JSON.parse(saved);
                }
            } catch (error) {
                console.error('Error loading saved templates:', error);
                certificateTemplates = {};
            }
        }

        // Save templates to memory storage
        function saveTemplatesToStorage() {
            try {
                localStorage.setItem('certificateTemplates', JSON.stringify(certificateTemplates));
                updateTemplateStats();
            } catch (error) {
                console.error('Error saving templates:', error);
                showToast('Error saving templates!', 'error');
            }
        }

        // Initialize sample data with current date
        function initializeSampleData() {
            const today = new Date();
            document.getElementById('sampleDate').value = today.toISOString().split('T')[0];
        }

        // Get template key for certificate type
        function getTemplateKey(certificateType) {
            return certificateType.replace(/\s+/g, '_').toLowerCase();
        }

        // Load template when certificate type is selected
        function loadTemplate() {
            const selectedType = document.getElementById('certificateTypeSelect').value;
            
            if (!selectedType) {
                showNoTemplateMessage();
                return;
            }

            currentCertificateType = selectedType;
            showLoadingSpinner();
            
            setTimeout(() => {
                populateCertificate();
                updateTemplateInfo();
                hideLoadingSpinner();
                showCertificateContainer();
            }, 500);
        }

        // Show loading spinner
        function showLoadingSpinner() {
            document.getElementById('loadingSpinner').style.display = 'block';
            document.getElementById('certificateContainer').classList.add('d-none');
            document.getElementById('noTemplateMessage').style.display = 'none';
        }

        // Hide loading spinner
        function hideLoadingSpinner() {
            document.getElementById('loadingSpinner').style.display = 'none';
        }

        // Show certificate container
        function showCertificateContainer() {
            document.getElementById('certificateContainer').classList.remove('d-none');
            document.getElementById('noTemplateMessage').style.display = 'none';
        }

        // Show no template message
        function showNoTemplateMessage() {
            document.getElementById('noTemplateMessage').style.display = 'block';
            document.getElementById('certificateContainer').classList.add('d-none');
            document.getElementById('templateInfo').classList.add('d-none');
        }

        // Populate certificate with template or default content
        function populateCertificate() {
            const templateKey = getTemplateKey(currentCertificateType);
            const savedTemplate = certificateTemplates[templateKey];
            
            let certificateContent;
            
            if (savedTemplate) {
                certificateContent = applySavedTemplate(savedTemplate);
            } else {
                certificateContent = getDefaultTemplate();
            }
            
            document.getElementById('certificatePreview').innerHTML = certificateContent;
        }

        // Apply saved template with current sample data
        function applySavedTemplate(template) {
            let content = template.content;
            
            const sampleData = getSampleData();
            const replacements = {
                '{{RESIDENT_NAME}}': sampleData.name,
                '{{CERTIFICATE_TYPE}}': currentCertificateType,
                '{{PURPOSE}}': sampleData.purpose,
                '{{REQUEST_DATE}}': sampleData.date,
                '{{SIGNATORY}}': sampleData.signatory,
                '{{CERTIFICATE_CONTENT}}': certificateTypes[currentCertificateType] || 'THIS CERTIFICATION is issued for whatever legal purpose it may serve.'
            };
            
            Object.keys(replacements).forEach(placeholder => {
                const regex = new RegExp(placeholder, 'g');
                content = content.replace(regex, `<span class="dynamic-field">${replacements[placeholder]}</span>`);
            });
            
            return content;
        }

        // Get sample data from form inputs
        function getSampleData() {
            return {
                name: document.getElementById('sampleName').value || 'Juan Dela Cruz',
                purpose: document.getElementById('samplePurpose').value || 'Employment purposes',
                signatory: document.getElementById('sampleSignatory').value || 'Hon. Maria Santos',
                date: formatDate(document.getElementById('sampleDate').value) || formatDate(new Date().toISOString().split('T')[0])
            };
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }

        // Get default template
        function getDefaultTemplate() {
            const sampleData = getSampleData();
            
            return `
                <!-- Certificate Header -->
                <div class="text-center mb-4">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <img src="https://via.placeholder.com/95x95/333/fff?text=Logo1" alt="Barangay Logo" class="img-fluid" style="max-height: 95px;">
                        </div>
                        <div class="col-6">
                            <h6 class="mb-0 editable" contenteditable="false" data-field="header_republic">Republic of the Philippines</h6>
                            <p class="mb-0 editable" contenteditable="false" data-field="header_province">Province of Bukidnon</p>
                            <p class="mb-0 editable" contenteditable="false" data-field="header_city">City of Valencia</p>
                            <h5 class="mb-0 editable" contenteditable="false" data-field="header_barangay">Barangay San Carlos</h5>
                            <p class="mb-0 editable" contenteditable="false" data-field="header_decoration">~ o ~ o ~ O ~ o ~ o ~</p>
                            <h6 class="mb-0 editable" contenteditable="false" data-field="header_office">OFFICE OF THE PUNONG BARANGAY</h6>
                            <br>
                            <h1 class="mt-2 editable" contenteditable="false" data-field="certificate_title">${currentCertificateType.toUpperCase()}</h1>
                        </div>
                        <div class="col-3">
                            <img src="VALENCIA.png" alt="City Logo" class="img-fluid" style="max-height: 100px;">
                        </div>
                    </div>
                </div>
                
                <br><br>
                
                <!-- Certificate Body -->
                <div class="mb-4">
                    <p class="mb-2 editable" contenteditable="false" data-field="greeting">TO WHOM IT MAY CONCERN:</p>
                    <br>
                    <p class="mb-2">
                        <span class="ms-5"></span><span class="editable" contenteditable="false" data-field="certify_intro">THIS IS TO CERTIFY that</span> 
                        <span class="fw-bold dynamic-field">${sampleData.name}</span> 
                        <span class="editable" contenteditable="false" data-field="certify_middle">has requested a</span> <span class="fw-bold dynamic-field">${currentCertificateType}</span> <span class="editable" contenteditable="false" data-field="certify_end">from this Office.</span>
                    </p>
                    <br>
                    <p class="mb-2">
                        <span class="ms-5"></span><span class="editable" contenteditable="false" data-field="certificate_content">${certificateTypes[currentCertificateType] || 'THIS CERTIFICATION is issued for whatever legal purpose it may serve.'}</span>
                    </p>
                    <br>
                    <p class="mb-2">
                        <span class="ms-5"></span><span class="editable" contenteditable="false" data-field="purpose_intro">THIS CERTIFICATION is being issued upon the request of the above named-person for:</span> 
                        <span class="fw-bold dynamic-field">${sampleData.purpose}</span>
                    </p>
                    <br>
                    <p class="mb-2">
                        <span class="editable" contenteditable="false" data-field="issue_intro">Issued this</span> <span class="fw-bold dynamic-field">${sampleData.date}</span> 
                        <span class="editable" contenteditable="false" data-field="issue_location">at the office of the Punong Barangay, San Carlos, City of Valencia, Bukidnon.</span>
                    </p>
                </div>
                
                <!-- Certificate Footer/Signatures -->
                <br><br><br><br><br>
                
                <div class="row mt-5">
                    <div class="col-6">
                        <p class="mb-0 text-center fw-bold dynamic-field">${sampleData.signatory}</p>
                        <p class="text-center editable" contenteditable="false" data-field="signatory_title">Sangguniang Barangay Member</p>
                    </div>
                    <div class="col-6">
                        <p class="mb-0 text-center editable" contenteditable="false" data-field="punong_name">Hon. Mariza T. Labe</p>
                        <p class="text-center editable" contenteditable="false" data-field="punong_title">Punong Barangay</p>
                    </div>
                </div>
            `;
        }

        // Update template info panel
        function updateTemplateInfo() {
            const templateKey = getTemplateKey(currentCertificateType);
            const hasCustomTemplate = certificateTemplates[templateKey];
            
            document.getElementById('templateInfo').classList.remove('d-none');
            document.getElementById('currentTemplateType').textContent = currentCertificateType;
            
            if (hasCustomTemplate) {
                document.getElementById('templateStatus').textContent = 'Custom';
                document.getElementById('templateStatus').className = 'status-badge bg-success';
                document.getElementById('lastModified').textContent = new Date(hasCustomTemplate.lastModified).toLocaleString();
            } else {
                document.getElementById('templateStatus').textContent = 'Default';
                document.getElementById('templateStatus').className = 'status-badge bg-secondary';
                document.getElementById('lastModified').textContent = 'Never modified';
            }
        }

        // Update preview when sample data changes
        function updatePreview() {
            if (currentCertificateType) {
                populateCertificate();
            }
        }

        // Toggle edit mode
        function toggleEditMode() {
            if (!currentCertificateType) {
                showToast('Please select a certificate type first!', 'error');
                return;
            }

            isEditMode = true;
            originalTemplate = document.getElementById('certificatePreview').innerHTML;
            
            const editables = document.querySelectorAll('.editable');
            editables.forEach(el => {
                el.setAttribute('contenteditable', 'true');
                el.addEventListener('input', handleEdit);
                el.addEventListener('paste', handlePaste);
            });
            
            // Update UI
            document.getElementById('editModeBtn').classList.add('d-none');
            document.getElementById('saveModeBtn').classList.remove('d-none');
            document.getElementById('cancelModeBtn').classList.remove('d-none');
            document.getElementById('editInstructions').classList.remove('d-none');
            
            showToast('Edit mode activated! Click on any text to edit it.', 'success');
        }

        // Handle edit events
        function handleEdit(event) {
            // Auto-save functionality could be added here
        }

        // Handle paste events to clean HTML
        function handlePaste(event) {
            event.preventDefault();
            const text = (event.originalEvent || event).clipboardData.getData('text/plain');
            document.execCommand('insertText', false, text);
        }

        // Save template
        function saveTemplate() {
            if (!currentCertificateType || !isEditMode) return;
            
            const templateKey = getTemplateKey(currentCertificateType);
            let templateContent = document.getElementById('certificatePreview').innerHTML;
            
            // Replace dynamic content with placeholders
            const sampleData = getSampleData();
            const replacements = {
                [sampleData.name]: '{{RESIDENT_NAME}}',
                [currentCertificateType]: '{{CERTIFICATE_TYPE}}',
                [sampleData.purpose]: '{{PURPOSE}}',
                [sampleData.date]: '{{REQUEST_DATE}}',
                [sampleData.signatory]: '{{SIGNATORY}}'
            };
            
            Object.keys(replacements).forEach(text => {
                const regex = new RegExp(`<span class="dynamic-field">${escapeRegExp(text)}</span>`, 'g');
                templateContent = templateContent.replace(regex, replacements[text]);
            });
            
            // Save template
            certificateTemplates[templateKey] = {
                content: templateContent,
                lastModified: new Date().toISOString(),
                certificateType: currentCertificateType
            };
            
            saveTemplatesToStorage();
            exitEditMode();
            updateTemplateInfo();
            
            showToast(`Template for "${currentCertificateType}" saved successfully!`, 'success');
        }

        // Cancel edit mode
        function cancelEdit() {
            if (originalTemplate) {
                document.getElementById('certificatePreview').innerHTML = originalTemplate;
            }
            exitEditMode();
            showToast('Changes cancelled.', 'error');
        }

       // Exit edit mode
        function exitEditMode() {
            isEditMode = false;
            originalTemplate = '';
            
            const editables = document.querySelectorAll('.editable');
            editables.forEach(el => {
                el.setAttribute('contenteditable', 'false');
                el.removeEventListener('input', handleEdit);
                el.removeEventListener('paste', handlePaste);
            });
            
            // Update UI
            document.getElementById('editModeBtn').classList.remove('d-none');
            document.getElementById('saveModeBtn').classList.add('d-none');
            document.getElementById('cancelModeBtn').classList.add('d-none');
            document.getElementById('editInstructions').classList.add('d-none');
        }

        // Reset template to default
        function resetTemplate() {
            if (!currentCertificateType) {
                showToast('Please select a certificate type first!', 'error');
                return;
            }

            if (confirm(`Are you sure you want to reset "${currentCertificateType}" template to default? This will remove all customizations.`)) {
                const templateKey = getTemplateKey(currentCertificateType);
                delete certificateTemplates[templateKey];
                saveTemplatesToStorage();
                populateCertificate();
                updateTemplateInfo();
                showToast(`Template for "${currentCertificateType}" reset to default.`, 'success');
            }
        }

        // Print preview
        function previewPrint() {
            if (!currentCertificateType) {
                showToast('Please select a certificate type first!', 'error');
                return;
            }

            // Exit edit mode if active
            if (isEditMode) {
                exitEditMode();
            }

            // Open print preview
            window.print();
        }

        // Export templates
        function exportTemplates() {
            try {
                const dataStr = JSON.stringify(certificateTemplates, null, 2);
                const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
                
                const exportFileDefaultName = `certificate-templates-${new Date().toISOString().split('T')[0]}.json`;
                
                const linkElement = document.createElement('a');
                linkElement.setAttribute('href', dataUri);
                linkElement.setAttribute('download', exportFileDefaultName);
                linkElement.click();
                
                showToast('Templates exported successfully!', 'success');
            } catch (error) {
                console.error('Export error:', error);
                showToast('Error exporting templates!', 'error');
            }
        }

        // Import templates
        function importTemplates() {
            document.getElementById('templateFileInput').click();
        }

        // Handle template import
        function handleTemplateImport(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (file.type !== 'application/json') {
                showToast('Please select a valid JSON file!', 'error');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const importedTemplates = JSON.parse(e.target.result);
                    
                    // Validate imported data
                    if (typeof importedTemplates !== 'object') {
                        throw new Error('Invalid template format');
                    }

                    if (confirm('This will replace all existing custom templates. Are you sure you want to continue?')) {
                        certificateTemplates = importedTemplates;
                        saveTemplatesToStorage();
                        updateTemplateStats();
                        
                        // Refresh current template if loaded
                        if (currentCertificateType) {
                            populateCertificate();
                            updateTemplateInfo();
                        }
                        
                        showToast('Templates imported successfully!', 'success');
                    }
                } catch (error) {
                    console.error('Import error:', error);
                    showToast('Error importing templates! Please check the file format.', 'error');
                }
            };
            
            reader.readAsText(file);
            event.target.value = ''; // Reset file input
        }

        // Update template statistics
        function updateTemplateStats() {
            const customCount = Object.keys(certificateTemplates).length;
            document.getElementById('totalTemplates').textContent = customCount;
        }

        // Escape regular expression special characters
        function escapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const toastElement = document.getElementById(type === 'success' ? 'successToast' : 'errorToast');
            const toastBody = document.getElementById(type === 'success' ? 'successToastBody' : 'errorToastBody');
            
            toastBody.textContent = message;
            
            const toast = new bootstrap.Toast(toastElement);
            toast.show();
        }

        // Prevent accidental page leaving when in edit mode
        window.addEventListener('beforeunload', function(e) {
            if (isEditMode) {
                e.preventDefault();
                e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                return e.returnValue;
            }
        });

        // Auto-save draft functionality (optional enhancement)
        function autosaveTemplate() {
            if (isEditMode && currentCertificateType) {
                const templateKey = getTemplateKey(currentCertificateType);
                const draftKey = `draft_${templateKey}`;
                const currentContent = document.getElementById('certificatePreview').innerHTML;
                
                try {
                    localStorage.setItem(draftKey, JSON.stringify({
                        content: currentContent,
                        timestamp: new Date().toISOString()
                    }));
                } catch (error) {
                    console.error('Auto-save error:', error);
                }
            }
        }

        // Load draft if available
        function loadDraft() {
            if (currentCertificateType) {
                const templateKey = getTemplateKey(currentCertificateType);
                const draftKey = `draft_${templateKey}`;
                
                try {
                    const draft = localStorage.getItem(draftKey);
                    if (draft) {
                        const draftData = JSON.parse(draft);
                        const draftAge = new Date() - new Date(draftData.timestamp);
                        
                        // Show draft if it's less than 1 hour old
                        if (draftAge < 3600000) {
                            if (confirm('A recent draft was found for this template. Would you like to load it?')) {
                                document.getElementById('certificatePreview').innerHTML = draftData.content;
                                toggleEditMode();
                            }
                        }
                        
                        // Clean up old drafts
                        localStorage.removeItem(draftKey);
                    }
                } catch (error) {
                    console.error('Draft loading error:', error);
                }
            }
        }

        // Auto-save every 30 seconds when in edit mode
        setInterval(autosaveTemplate, 30000);

        // Additional utility functions for enhanced functionality
        function validateTemplate(content) {
            // Basic validation to ensure template has required elements
            const requiredFields = ['RESIDENT_NAME', 'CERTIFICATE_TYPE', 'PURPOSE'];
            const missingFields = requiredFields.filter(field => !content.includes(`{{${field}}}`));
            
            if (missingFields.length > 0) {
                showToast(`Warning: Template is missing required fields: ${missingFields.join(', ')}`, 'error');
                return false;
            }
            
            return true;
        }

        function generateTemplatePreview(templateType) {
            // Generate a quick preview without loading full template
            const basicContent = certificateTypes[templateType] || 'Certificate content...';
            return `
                <div class="text-center">
                    <h4>${templateType.toUpperCase()}</h4>
                    <p class="mt-3">${basicContent.substring(0, 100)}...</p>
                </div>
            `;
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 's':
                        e.preventDefault();
                        if (isEditMode) saveTemplate();
                        break;
                    case 'e':
                        e.preventDefault();
                        if (!isEditMode && currentCertificateType) toggleEditMode();
                        break;
                    case 'p':
                        e.preventDefault();
                        previewPrint();
                        break;
                    case 'Escape':
                        if (isEditMode) cancelEdit();
                        break;
                }
            }
        });

        // Initialize tooltips if Bootstrap 5 tooltips are needed
        function initializeTooltips() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }

        // Call initialize tooltips after DOM is loaded
        document.addEventListener('DOMContentLoaded', initializeTooltips);
    </script>
</body>
</html>