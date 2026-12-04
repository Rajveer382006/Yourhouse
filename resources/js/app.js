import './bootstrap';

const menuToggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');

menuToggle?.addEventListener('click', () => {
    const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!expanded));
    menu?.classList.toggle('is-open', !expanded);
});

menu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        menuToggle?.setAttribute('aria-expanded', 'false');
        menu.classList.remove('is-open');
    });
});

document.querySelectorAll('[data-dismiss]').forEach((button) => {
    button.addEventListener('click', () => button.parentElement?.remove());
});

const galleryMain = document.querySelector('[data-gallery-main]');

document.querySelectorAll('[data-gallery-image]').forEach((button) => {
    button.addEventListener('click', () => {
        const image = button.getAttribute('data-gallery-image');
        if (image && galleryMain instanceof HTMLImageElement) {
            galleryMain.src = image;
        }
    });
});

const propertyWizard = document.querySelector('[data-property-wizard]');

if (propertyWizard instanceof HTMLFormElement) {
    const panels = [...propertyWizard.querySelectorAll('[data-step-panel]')];
    const indicators = [...document.querySelectorAll('[data-step-indicator]')];
    const photoInput = propertyWizard.querySelector('#property-photos');
    const dropzone = propertyWizard.querySelector('[data-photo-dropzone]');
    const previews = propertyWizard.querySelector('[data-photo-previews]');
    const errorBox = propertyWizard.querySelector('[data-wizard-error]');
    const photoLimit = 8;
    const photoSizeLimit = 8 * 1024 * 1024;
    const allowedPhotoTypes = ['image/jpeg', 'image/png', 'image/webp'];
    let activeStep = 1;
    let photoSequence = 0;
    let selectedPhotos = [];
    let coverPhotoId = null;

    const showWizardError = (message) => {
        errorBox.textContent = message;
        errorBox.hidden = false;
        errorBox.focus();
    };

    const clearWizardError = () => {
        errorBox.textContent = '';
        errorBox.hidden = true;
    };

    const fieldValue = (selector) => propertyWizard.querySelector(selector)?.value?.trim() ?? '';

    const updateReview = () => {
        const title = fieldValue('[name="title"]');
        const area = fieldValue('[name="area"]');
        const city = fieldValue('[name="city"]');
        const type = propertyWizard.querySelector('[name="type"]');
        const listingType = propertyWizard.querySelector('[name="listing_type"]');
        const price = fieldValue('[name="price"]');
        const bedrooms = fieldValue('[name="bedrooms"]');
        const bathrooms = fieldValue('[name="bathrooms"]');
        const areaSize = fieldValue('[name="area_size"]');
        const areaUnit = fieldValue('[name="area_unit"]');
        const coverPhoto = selectedPhotos.find((photo) => photo.id === coverPhotoId) ?? selectedPhotos[0];
        const reviewPhoto = propertyWizard.querySelector('[data-review-photo]');
        const reviewTitle = propertyWizard.querySelector('[data-review-title]');
        const reviewLocation = propertyWizard.querySelector('[data-review-location]');
        const reviewPrice = propertyWizard.querySelector('[data-review-price]');
        const reviewSpecs = propertyWizard.querySelector('[data-review-specs]');

        reviewTitle.textContent = title || 'Your property title';
        reviewLocation.textContent = [area, city].filter(Boolean).join(', ') || 'Your area, city';
        reviewPrice.textContent = price
            ? `${listingType.value === 'rent' ? '₹' : '₹'}${new Intl.NumberFormat('en-IN').format(Number(price))}${listingType.value === 'rent' ? ' / month' : ''}`
            : 'Price to be added';
        reviewSpecs.textContent = [
            type.value && type.selectedOptions[0]?.textContent,
            bedrooms && `${bedrooms} bed`,
            bathrooms && `${bathrooms} bath`,
            areaSize && `${areaSize} ${areaUnit}`,
        ].filter(Boolean).join(' · ') || 'Property details';
        reviewPhoto.replaceChildren();

        if (coverPhoto) {
            const image = document.createElement('img');
            image.src = coverPhoto.previewUrl;
            image.alt = 'Selected cover photo';
            reviewPhoto.append(image);
        }
    };

    const syncPhotoInput = () => {
        const transfer = new DataTransfer();
        selectedPhotos.forEach(({ file }) => transfer.items.add(file));
        photoInput.files = transfer.files;
    };

    const renderPhotoPreviews = () => {
        previews.replaceChildren();

        selectedPhotos.forEach((photo) => {
            const card = document.createElement('article');
            card.className = `photo-preview${photo.id === coverPhotoId ? ' is-cover' : ''}`;

            const image = document.createElement('img');
            image.src = photo.previewUrl;
            image.alt = `Property photo: ${photo.file.name}`;

            const imageActions = document.createElement('div');
            imageActions.className = 'photo-preview-actions';

            const coverButton = document.createElement('button');
            coverButton.type = 'button';
            coverButton.className = 'photo-cover-button';
            coverButton.textContent = photo.id === coverPhotoId ? 'Cover photo' : 'Set as cover';
            coverButton.setAttribute('aria-pressed', String(photo.id === coverPhotoId));
            coverButton.addEventListener('click', () => {
                coverPhotoId = photo.id;
                renderPhotoPreviews();
                updateReview();
            });

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'photo-remove-button';
            removeButton.textContent = 'Remove';
            removeButton.setAttribute('aria-label', `Remove ${photo.file.name}`);
            removeButton.addEventListener('click', () => {
                URL.revokeObjectURL(photo.previewUrl);
                selectedPhotos = selectedPhotos.filter((selected) => selected.id !== photo.id);
                if (coverPhotoId === photo.id) {
                    coverPhotoId = selectedPhotos[0]?.id ?? null;
                }
                syncPhotoInput();
                renderPhotoPreviews();
                updateReview();
            });

            imageActions.append(coverButton, removeButton);
            card.append(image, imageActions);
            previews.append(card);
        });

        syncPhotoInput();
        updateReview();
    };

    const addPhotos = (files) => {
        clearWizardError();
        const acceptedFiles = [];
        const rejectedFiles = [];

        [...files].forEach((file) => {
            const extensionIsAllowed = /\.(jpe?g|png|webp)$/i.test(file.name);
            if ((!allowedPhotoTypes.includes(file.type) && !extensionIsAllowed) || file.size > photoSizeLimit) {
                rejectedFiles.push(file.name);
            } else if (selectedPhotos.length + acceptedFiles.length < photoLimit) {
                acceptedFiles.push(file);
            }
        });

        acceptedFiles.forEach((file) => {
            const photo = {
                id: ++photoSequence,
                file,
                previewUrl: URL.createObjectURL(file),
            };
            selectedPhotos.push(photo);
            coverPhotoId ??= photo.id;
        });

        renderPhotoPreviews();

        if (rejectedFiles.length) {
            showWizardError(`${rejectedFiles.join(', ')} could not be added. Choose JPG, PNG or WEBP photos up to 8 MB each.`);
        } else if (selectedPhotos.length >= photoLimit && files.length > acceptedFiles.length) {
            showWizardError('You can add up to 8 photos.');
        }
    };

    const setStep = (step) => {
        activeStep = step;
        panels.forEach((panel) => {
            panel.hidden = Number(panel.dataset.stepPanel) !== step;
        });
        indicators.forEach((indicator) => {
            const indicatorStep = Number(indicator.dataset.stepIndicator);
            indicator.classList.toggle('is-active', indicatorStep === step);
            indicator.classList.toggle('is-complete', indicatorStep < step);
            if (indicatorStep === step) {
                indicator.setAttribute('aria-current', 'step');
            } else {
                indicator.removeAttribute('aria-current');
            }
        });
        document.querySelector('[data-progress-bar]').style.width = `${((step - 1) / (panels.length - 1)) * 100}%`;
        clearWizardError();
        updateReview();
    };

    const validatePanel = (step) => {
        const panel = panels.find((item) => Number(item.dataset.stepPanel) === step);
        const invalidField = [...panel.querySelectorAll('input, select, textarea')]
            .find((field) => field.willValidate && !field.checkValidity());

        if (invalidField) {
            invalidField.reportValidity();
            invalidField.focus();
            return false;
        }

        return true;
    };

    const updateTypeFields = () => {
        const residential = ['house', 'apartment', 'villa'].includes(propertyWizard.querySelector('[data-property-type]').value);
        propertyWizard.querySelectorAll('[data-residential-field] input, [data-residential-field] select').forEach((field) => {
            field.required = residential;
            field.closest('[data-residential-field]').hidden = !residential;
            if (!residential) {
                field.value = '';
            }
        });
    };

    const updateListingFields = () => {
        const isRental = propertyWizard.querySelector('[data-listing-type]').value === 'rent';
        propertyWizard.querySelector('[data-price-label]').firstChild.textContent = isRental ? 'Monthly rent ' : 'Property price ';
        propertyWizard.querySelector('[data-security-deposit]').hidden = !isRental;
        updateReview();
    };

    photoInput?.addEventListener('change', (event) => {
        addPhotos(event.currentTarget.files);
    });

    dropzone?.addEventListener('dragover', (event) => {
        event.preventDefault();
        dropzone.classList.add('is-dragging');
    });
    dropzone?.addEventListener('dragleave', () => dropzone.classList.remove('is-dragging'));
    dropzone?.addEventListener('drop', (event) => {
        event.preventDefault();
        dropzone.classList.remove('is-dragging');
        addPhotos(event.dataTransfer.files);
    });

    propertyWizard.querySelectorAll('[data-next]').forEach((button) => {
        button.addEventListener('click', () => {
            if (activeStep === 1) {
                if (!selectedPhotos.length) {
                    showWizardError('Add at least one property photo before continuing.');
                    photoInput.focus();
                    return;
                }
                setStep(2);
            } else if (validatePanel(activeStep)) {
                setStep(3);
            }
        });
    });

    propertyWizard.querySelectorAll('[data-previous]').forEach((button) => {
        button.addEventListener('click', () => setStep(Math.max(1, activeStep - 1)));
    });

    propertyWizard.querySelector('[data-property-type]').addEventListener('change', updateTypeFields);
    propertyWizard.querySelector('[data-listing-type]').addEventListener('change', updateListingFields);
    propertyWizard.addEventListener('input', updateReview);
    propertyWizard.addEventListener('change', updateReview);

    propertyWizard.addEventListener('submit', (event) => {
        event.preventDefault();
        clearWizardError();

        if (!selectedPhotos.length) {
            setStep(1);
            showWizardError('Add at least one property photo before submitting.');
            return;
        }
        if (!validatePanel(3)) {
            return;
        }

        const formData = new FormData(propertyWizard);
        formData.delete('photos[]');
        const orderedPhotos = [...selectedPhotos].sort((a, b) => (
            a.id === coverPhotoId ? -1 : b.id === coverPhotoId ? 1 : 0
        ));
        orderedPhotos.forEach(({ file }) => formData.append('photos[]', file, file.name));

        const submitButton = propertyWizard.querySelector('[data-submit]');
        const progress = propertyWizard.querySelector('[data-upload-progress]');
        const percentLabel = propertyWizard.querySelector('[data-upload-percent]');
        const progressBar = propertyWizard.querySelector('[data-upload-bar]');
        const progressTrack = propertyWizard.querySelector('[role="progressbar"]');
        const originalButtonMarkup = submitButton.innerHTML;
        const request = new XMLHttpRequest();

        submitButton.disabled = true;
        submitButton.textContent = 'Submitting…';
        progress.hidden = false;
        request.open('POST', propertyWizard.action);
        request.setRequestHeader('Accept', 'application/json');
        request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        request.setRequestHeader('X-CSRF-TOKEN', propertyWizard.querySelector('[name="_token"]').value);

        request.upload.addEventListener('progress', (progressEvent) => {
            if (!progressEvent.lengthComputable) {
                return;
            }
            const percent = Math.round((progressEvent.loaded / progressEvent.total) * 100);
            percentLabel.textContent = `${percent}%`;
            progressTrack.setAttribute('aria-valuenow', String(percent));
            progressBar.style.width = `${percent}%`;
        });

        request.addEventListener('load', () => {
            let response = {};
            try {
                response = JSON.parse(request.responseText);
            } catch {
                response = {};
            }

            if (request.status >= 200 && request.status < 300 && response.redirect) {
                window.location.assign(response.redirect);
                return;
            }

            const errors = response.errors ? Object.values(response.errors).flat() : [];
            showWizardError(errors[0] ?? response.message ?? 'Your listing could not be submitted. Please review the form and try again.');
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonMarkup;
            progress.hidden = true;
        });

        request.addEventListener('error', () => {
            showWizardError('We couldn’t reach the server. Your listing has not been submitted; please try again.');
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonMarkup;
            progress.hidden = true;
        });

        request.send(formData);
    });

    updateTypeFields();
    updateListingFields();
    renderPhotoPreviews();
}

document.querySelectorAll('[data-contact-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const submitButton = form.querySelector('[data-contact-submit]');
        submitButton.disabled = true;
        submitButton.textContent = 'Sending…';
    });
});
