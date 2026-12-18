import * as pdfjsLib from './pdfjs/pdf.mjs';

pdfjsLib.GlobalWorkerOptions.workerSrc = '/js/pdfjs/pdf.worker.mjs';

document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('pdf-modal');
    const viewer = document.getElementById('pdf-canvas');

    if (!modal || !viewer) {
        console.error('Éléments de la modale PDF introuvables.');
        return;
    }

    const context = viewer.getContext('2d');
    const container = document.getElementById('pdf-container');

    const modalTitle = document.getElementById('pdf-modal-title');
    const closeButton = document.getElementById('pdf-modal-close');
    const overlay = modal.querySelector('.pdf-modal-overlay');

    // IMPORTANT : seuls les boutons des cartes ouvrent un PDF.
    const openButtons = document.querySelectorAll('.research-card .research-link');

    const prevButton = document.getElementById('pdf-prev');
    const nextButton = document.getElementById('pdf-next');

    const pageNumberInput = document.getElementById('pdf-page-number');
    const pageCount = document.getElementById('pdf-page-count');

    const zoomInButton = document.getElementById('pdf-zoom-in');
    const zoomOutButton = document.getElementById('pdf-zoom-out');
    const zoomValue = document.getElementById('pdf-zoom-value');

    const loading = document.getElementById('pdf-loading');

    let pdfDocument = null;
    let currentPage = 1;
    let scale = 1;
    let loadingTask = null;
    let renderingTask = null;

    // OUVRIR UN PDF
    openButtons.forEach(button => {

        button.addEventListener('click', async () => {

            // Récupération et vérification de l'URL
            const pdfUrl = button.getAttribute('data-pdf');
            const title = button.getAttribute('data-title') || 'Document';

            console.log('PDF sélectionné :', pdfUrl);

            if (!pdfUrl || !pdfUrl.trim()) {
                console.error('Aucune URL PDF trouvée sur ce bouton.', button);
                alert('Aucun fichier PDF associé à cette publication.');
                return;
            }

            // Nettoyage d'un éventuel document précédent
            if (loadingTask) {
                await loadingTask.destroy();
                loadingTask = null;
            }

            pdfDocument = null;

            modalTitle.textContent = title;
            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            loading.style.display = 'block';
            loading.textContent = 'Chargement du document...';
            viewer.style.display = 'none';

            currentPage = 1;
            scale = 1;

            pageNumberInput.value = 1;
            zoomValue.textContent = '100%';
            pageCount.textContent = '0';

            try {

                loadingTask = pdfjsLib.getDocument({
                    url: pdfUrl
                });

                pdfDocument = await loadingTask.promise;

                pageCount.textContent = pdfDocument.numPages;

                await renderPage(1);

            } catch (error) {

                console.error('Erreur PDF.js :', error);
                loading.textContent = 'Impossible de charger le document PDF.';

            }

        });

    });

    // AFFICHER UNE PAGE
    async function renderPage(pageNumber) {

        if (!pdfDocument) return;

        if (renderingTask) {
            try {
                await renderingTask.cancel();
            } catch (error) {
            }
            renderingTask = null;
        }

        loading.style.display = 'block';
        viewer.style.display = 'none';

        try {

            const page = await pdfDocument.getPage(pageNumber);
            const viewport = page.getViewport({scale});
            const pixelRatio = window.devicePixelRatio || 1;

            viewer.width = Math.floor(viewport.width * pixelRatio);
            viewer.height = Math.floor(viewport.height * pixelRatio);

            viewer.style.width = `${viewport.width}px`;
            viewer.style.height = `${viewport.height}px`;

            renderingTask = page.render({
                canvasContext: context,
                viewport,
                transform: pixelRatio !== 1
                    ? [pixelRatio, 0, 0, pixelRatio, 0, 0]
                    : null
            });

            await renderingTask.promise;
            renderingTask = null;

            currentPage = pageNumber;
            pageNumberInput.value = currentPage;

            zoomValue.textContent = `${Math.round(scale * 100)}%`;

            prevButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= pdfDocument.numPages;

            loading.style.display = 'none';
            viewer.style.display = 'block';

        } catch (error) {

            if (error.name !== 'RenderingCancelledException') {
                console.error('Erreur de rendu :', error);
            }

        }

    }

    // PAGE PRÉCÉDENTE
    prevButton.addEventListener('click', () => {
        if (currentPage > 1) renderPage(currentPage - 1);
    });

    // PAGE SUIVANTE
    nextButton.addEventListener('click', () => {
        if (pdfDocument && currentPage < pdfDocument.numPages) {
            renderPage(currentPage + 1);
        }
    });

    // NUMÉRO DE PAGE
    pageNumberInput.addEventListener('change', () => {

        if (!pdfDocument) return;

        const page = Math.max(
            1,
            Math.min(pdfDocument.numPages, Number(pageNumberInput.value) || 1)
        );

        renderPage(page);

    });

    // ZOOM +
    zoomInButton.addEventListener('click', () => {
        if (scale < 2.5) {
            scale = Math.min(2.5, scale + 0.1);
            renderPage(currentPage);
        }
    });

    // ZOOM -
    zoomOutButton.addEventListener('click', () => {
        if (scale > 0.5) {
            scale = Math.max(0.5, scale - 0.1);
            renderPage(currentPage);
        }
    });

    // FERMER LA MODALE
    async function closeModal() {

        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (renderingTask) {
            try {
                await renderingTask.cancel();
            } catch (error) {
            }
            renderingTask = null;
        }

        if (loadingTask) {
            await loadingTask.destroy();
            loadingTask = null;
        }

        pdfDocument = null;

        context.clearRect(0, 0, viewer.width, viewer.height);

        viewer.style.display = 'none';
        loading.style.display = 'block';
        loading.textContent = 'Chargement du document...';

        pageCount.textContent = '0';
        pageNumberInput.value = 1;

    }

    closeButton.addEventListener('click', closeModal);
    overlay.addEventListener('click', closeModal);

    // CLAVIER
    document.addEventListener('keydown', event => {

        if (!modal.classList.contains('active')) return;

        if (event.key === 'Escape') closeModal();

        if (event.key === 'ArrowRight' && pdfDocument) {
            if (currentPage < pdfDocument.numPages) {
                renderPage(currentPage + 1);
            }
        }

        if (event.key === 'ArrowLeft' && pdfDocument) {
            if (currentPage > 1) {
                renderPage(currentPage - 1);
            }
        }

        if (
            (event.ctrlKey || event.metaKey) &&
            ['p', 's'].includes(event.key.toLowerCase())
        ) {
            event.preventDefault();
        }

    });

});
