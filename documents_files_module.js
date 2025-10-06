 // Sample file data organized by categories
 const filesByCategory = {
    documents: [
        { 
            id: 'file1', 
            name: 'Patient Record - Juan Dela Cruz.pdf', 
            type: 'pdf', 
            size: '2.4 MB', 
            date: 'Jun 15, 2024',
            preview: false,
            url: 'https://example.com/files/file1.pdf',
            group: null
        },
        { 
            id: 'file3', 
            name: 'Treatment Plan.docx', 
            type: 'word', 
            size: '1.8 MB', 
            date: 'Jun 5, 2024',
            preview: false,
            url: 'https://example.com/files/file3.docx',
            group: null
        },
        { 
            id: 'file4', 
            name: 'Monthly Report.xlsx', 
            type: 'excel', 
            size: '4.5 MB', 
            date: 'Jun 1, 2024',
            preview: false,
            url: 'https://example.com/files/file4.xlsx',
            group: null
        }
    ],
    images: [
        { 
            id: 'file2', 
            name: 'X-Ray - Maria Reyes.png', 
            type: 'image', 
            size: '3.1 MB', 
            date: 'Jun 10, 2024',
            preview: true,
            previewUrl: 'https://via.placeholder.com/600x400?text=X-Ray+Preview',
            url: 'https://example.com/files/file2.png',
            group: null
        },
        { 
            id: 'file5', 
            name: 'Panoramic Scan.jpg', 
            type: 'image', 
            size: '2.8 MB', 
            date: 'May 28, 2024',
            preview: true,
            previewUrl: 'https://via.placeholder.com/600x400?text=Panoramic+Scan',
            url: 'https://example.com/files/file5.jpg',
            group: null
        }
    ],
    consentForms: [
        { 
            id: 'file6', 
            name: 'Consent Form - Dental Surgery.pdf', 
            type: 'pdf', 
            size: '1.2 MB', 
            date: 'Jun 18, 2024',
            preview: false,
            url: 'https://example.com/files/file6.pdf',
            group: null
        },
        { 
            id: 'file7', 
            name: 'Privacy Agreement.pdf', 
            type: 'pdf', 
            size: '0.9 MB', 
            date: 'Jun 12, 2024',
            preview: false,
            url: 'https://example.com/files/file7.pdf',
            group: null
        }
    ],
    others: []
};

// DOM Elements
const filesContainer = document.getElementById('files-container');
const searchInput = document.getElementById('search-input');
const createGroupBtn = document.getElementById('create-group-btn');
const selectItemsBtn = document.getElementById('select-items-btn');
const cancelGroupBtn = document.getElementById('cancel-group-btn');
const previewModal = document.getElementById('preview-modal');
const closePreview = document.getElementById('close-preview');
const previewImage = document.getElementById('preview-image');
const unsupportedFile = document.getElementById('unsupported-file');
const previewTitle = document.getElementById('preview-title');
const openBtn = document.getElementById('open-btn');
const modalDownloadBtn = document.getElementById('modal-download-btn');
const modalDeleteBtn = document.getElementById('modal-delete-btn');
const groupModal = document.getElementById('group-modal');
const closeGroupModal = document.getElementById('close-group-modal');
const groupNameInput = document.getElementById('group-name-input');
const confirmGroupBtn = document.getElementById('confirm-group-btn');
const columnTabs = document.querySelectorAll('.column-tab');

// State variables
let currentFile = null;
let groupingMode = false;
let selectedFiles = [];
let groups = [];
let currentTab = 'documents';
let groupColors = ['group-color-1', 'group-color-2', 'group-color-3', 'group-color-4', 'group-color-5'];
let nextColorIndex = 0;
let originalFiles = JSON.parse(JSON.stringify(filesByCategory)); // Keep original files for search reset

// Function to get all files from all categories
function getAllFiles() {
    return Object.values(filesByCategory).flat();
}

// Function to check if a group has files from multiple categories
function isCrossCategoryGroup(groupName) {
    const categoriesWithGroup = new Set();
    Object.entries(filesByCategory).forEach(([category, files]) => {
        if (category === 'others') return;
        if (files.some(file => file.group === groupName)) {
            categoriesWithGroup.add(category);
        }
    });
    return categoriesWithGroup.size > 1;
}

// Function to move cross-category groups to Others
function moveCrossCategoryGroupsToOthers() {
    // First get all cross-category groups
    const allFiles = getAllFiles();
    const crossCategoryGroups = new Set();
    
    allFiles.forEach(file => {
        if (file.group && isCrossCategoryGroup(file.group)) {
            crossCategoryGroups.add(file.group);
        }
    });

    // Move these groups to Others
    filesByCategory.others = allFiles.filter(file => 
        file.group && crossCategoryGroups.has(file.group)
    );

    // Remove these files from their original categories
    Object.keys(filesByCategory).forEach(category => {
        if (category !== 'others') {
            filesByCategory[category] = filesByCategory[category].filter(file => 
                !file.group || !crossCategoryGroups.has(file.group)
            );
        }
    });
}

// Render files in columns
function renderFiles() {
    filesContainer.innerHTML = '';
    moveCrossCategoryGroupsToOthers();
    
    // Create columns for each category
    Object.entries(filesByCategory).forEach(([category, files]) => {
        const columnDiv = document.createElement('div');
        columnDiv.className = `files-column ${category === currentTab ? 'active' : ''}`;
        columnDiv.id = `${category}-column`;
        
        // Create grid for files
        const gridDiv = document.createElement('div');
        gridDiv.className = 'files-grid';
        
        // Organize files by group
        const groupedFiles = {};
        const ungroupedFiles = [];
        
        files.forEach(file => {
            if (file.group) {
                if (!groupedFiles[file.group]) {
                    groupedFiles[file.group] = [];
                }
                groupedFiles[file.group].push(file);
            } else {
                ungroupedFiles.push(file);
            }
        });
        
        // Render grouped files first
        Object.entries(groupedFiles).forEach(([groupName, groupFiles]) => {
            const groupColorClass = groupColors[groupName.charCodeAt(0) % groupColors.length];
            
            const folderCard = document.createElement('div');
            folderCard.className = `folder-card ${groupColorClass}`;

            
            const folderHeader = document.createElement('div');
            folderHeader.className = 'folder-header';
            folderHeader.innerHTML = `
                <div class="folder-icon">📁</div>
                <div class="folder-name">${groupName}</div>
            `;
            
            const folderContents = document.createElement('div');
            folderContents.className = 'folder-contents';
            
            groupFiles.forEach(file => {
                const folderFile = document.createElement('div');
                folderFile.className = 'folder-file';
                folderFile.innerHTML = `
                    <div class="folder-file-icon">
                        ${file.type === 'pdf' ? '📄' : 
                          file.type === 'image' ? '🖼️' : 
                          file.type === 'word' ? '📝' : '📊'}
                    </div>
                    <div class="folder-file-name">${file.name}</div>
                `;
                folderContents.appendChild(folderFile);
            });
            
            folderCard.appendChild(folderHeader);
            folderCard.appendChild(folderContents);
            gridDiv.appendChild(folderCard);
        });
        
        // Render ungrouped files
        ungroupedFiles.forEach(file => {
            const fileCard = document.createElement('div');
            fileCard.className = 'file-card';
            fileCard.setAttribute('data-id', file.id);
            
            if (selectedFiles.includes(file.id)) {
                fileCard.classList.add('selected');
            }
            
            fileCard.innerHTML = `
                <input type="checkbox" class="checkbox" ${selectedFiles.includes(file.id) ? 'checked' : ''}>
                <div class="file-icon ${file.type}">
                    ${file.type === 'pdf' ? '📄' : 
                      file.type === 'image' ? '🖼️' : 
                      file.type === 'word' ? '📝' : '📊'}
                </div>
                <div class="file-name">${file.name}</div>
                <div class="file-meta">${file.size} • ${file.date}</div>
            `;
            
            gridDiv.appendChild(fileCard);
        });
        
        columnDiv.appendChild(gridDiv);
        filesContainer.appendChild(columnDiv);
    });
    
    // Add grouping mode class if needed
    if (groupingMode) {
        filesContainer.classList.add('grouping-mode');
        selectItemsBtn.style.display = 'block';
        cancelGroupBtn.style.display = 'block';
        createGroupBtn.style.display = 'none';
    } else {
        filesContainer.classList.remove('grouping-mode');
        selectItemsBtn.style.display = 'none';
        cancelGroupBtn.style.display = 'none';
        createGroupBtn.style.display = 'block';
    }
}

// Tab switching functionality
columnTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        const tabName = tab.getAttribute('data-tab');
        
        // Update active tab
        columnTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        
        // Update current tab
        currentTab = tabName;
        
        // Re-render files to show only the active column
        renderFiles();
    });
});

// Search functionality
searchInput.addEventListener('input', () => {
    const searchTerm = searchInput.value.toLowerCase();
    
    if (searchTerm === '') {
        // Reset to original files when search is cleared
        Object.keys(filesByCategory).forEach(category => {
            filesByCategory[category] = JSON.parse(JSON.stringify(originalFiles[category]));
        });
    } else {
        // Filter files in each category
        Object.keys(filesByCategory).forEach(category => {
            filesByCategory[category] = originalFiles[category].filter(file => 
                file.name.toLowerCase().includes(searchTerm)
            );
        });
    }
    
    renderFiles();
});

// File click handler
filesContainer.addEventListener('click', (e) => {
    const fileCard = e.target.closest('.file-card');
    if (!fileCard) return;
    
    const checkbox = fileCard.querySelector('.checkbox');
    const fileId = fileCard.getAttribute('data-id');
    
    // If we're in grouping mode
    if (groupingMode) {
        // Toggle selection
        if (selectedFiles.includes(fileId)) {
            selectedFiles = selectedFiles.filter(id => id !== fileId);
        } else {
            selectedFiles.push(fileId);
        }
        
        renderFiles();
        return;
    }
    
    // Normal mode - show preview
    // Find the file in any category
    for (const category in filesByCategory) {
        currentFile = filesByCategory[category].find(f => f.id === fileId);
        if (currentFile) break;
    }
    
    if (!currentFile) return;
    
    previewTitle.textContent = currentFile.name;
    
    if (currentFile.preview) {
        previewImage.src = currentFile.previewUrl;
        previewImage.style.display = 'block';
        unsupportedFile.style.display = 'none';
    } else {
        previewImage.style.display = 'none';
        unsupportedFile.style.display = 'block';
    }
    
    previewModal.style.display = 'flex';
});

// Create group button
createGroupBtn.addEventListener('click', () => {
    groupingMode = true;
    selectedFiles = [];
    renderFiles();
});

// Cancel grouping mode
cancelGroupBtn.addEventListener('click', () => {
    groupingMode = false;
    selectedFiles = [];
    renderFiles();
});

// Select items button
selectItemsBtn.addEventListener('click', () => {
    if (selectedFiles.length === 0) {
        alert('Please select at least one file to group');
        return;
    }
    
    groupModal.style.display = 'flex';
});

// Confirm group creation
confirmGroupBtn.addEventListener('click', () => {
    const groupName = groupNameInput.value.trim();
    
    if (!groupName) {
        alert('Please enter a group name');
        return;
    }
    
    // Add group to selected files in all categories
    Object.keys(filesByCategory).forEach(category => {
        filesByCategory[category].forEach(file => {
            if (selectedFiles.includes(file.id)) {
                file.group = groupName;
            }
        });
    });
    
    // Update original files to maintain search functionality
    Object.keys(originalFiles).forEach(category => {
        originalFiles[category].forEach(file => {
            if (selectedFiles.includes(file.id)) {
                file.group = groupName;
            }
        });
    });
    
    // Reset grouping mode
    groupingMode = false;
    selectedFiles = [];
    groupNameInput.value = '';
    groupModal.style.display = 'none';
    
    renderFiles();
});

// Close modals
closePreview.addEventListener('click', () => {
    previewModal.style.display = 'none';
});

closeGroupModal.addEventListener('click', () => {
    groupModal.style.display = 'none';
});

// Open file in new tab
openBtn.addEventListener('click', () => {
    if (currentFile) {
        window.open(currentFile.url, '_blank');
    }
});

// Download button
modalDownloadBtn.addEventListener('click', () => {
    if (currentFile) {
        alert(`Downloading ${currentFile.name}`);
        // In a real app, this would trigger the download
    }
});

// Delete button
modalDeleteBtn.addEventListener('click', () => {
    if (currentFile && confirm(`Are you sure you want to delete ${currentFile.name}?`)) {
        // Find and remove the file from its category
        for (const category in filesByCategory) {
            const index = filesByCategory[category].findIndex(f => f.id === currentFile.id);
            if (index !== -1) {
                filesByCategory[category].splice(index, 1);
                break;
            }
        }
        
        // Also remove from original files
        for (const category in originalFiles) {
            const index = originalFiles[category].findIndex(f => f.id === currentFile.id);
            if (index !== -1) {
                originalFiles[category].splice(index, 1);
                break;
            }
        }
        
        renderFiles();
        previewModal.style.display = 'none';
    }
});

// Upload button functionality
const uploadModal = document.getElementById('upload-modal');
const uploadBtn = document.getElementById('upload-btn');
const closeUploadModal = document.getElementById('close-upload-modal');
const uploadForm = document.getElementById('upload-form');

// Show the modal when "Upload File" button is clicked
uploadBtn.addEventListener('click', () => {
    uploadModal.style.display = 'flex';
});

// Close modal
closeUploadModal.addEventListener('click', () => {
    uploadModal.style.display = 'none';
    uploadForm.reset();
});

// Handle form submission
uploadForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const formData = new FormData(uploadForm);

    fetch('upload_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        alert(`${data.length} file(s) uploaded successfully!`);
        uploadModal.style.display = 'none';
        uploadForm.reset();
        renderFiles(); // Refresh the file UI (optional)
    })
    .catch(err => {
        alert("Upload failed. Please try again.");
        console.error(err);
    });
});


// Helper function to format file size
function formatFileSize(bytes) {
if (bytes === 0) return '0 Bytes';
const k = 1024;
const sizes = ['Bytes', 'KB', 'MB', 'GB'];
const i = Math.floor(Math.log(bytes) / Math.log(k));
return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
}





// Close modal when clicking outside
window.addEventListener('click', (e) => {
    if (e.target === previewModal) {
        previewModal.style.display = 'none';
    }
    if (e.target === groupModal) {
        groupModal.style.display = 'none';
    }
});

// Initialize
renderFiles();
