<?php
$images_root = __DIR__ . DIRECTORY_SEPARATOR . 'images';
$gallery_folder_name = null;

if (is_dir($images_root)) {
    foreach (scandir($images_root) as $entry) {
        if (strtolower($entry) === 'galleria' && is_dir($images_root . DIRECTORY_SEPARATOR . $entry)) {
            $gallery_folder_name = $entry;
            break;
        }
    }
}

$gallery_root = $gallery_folder_name
    ? $images_root . DIRECTORY_SEPARATOR . $gallery_folder_name
    : null;
$gallery_url_root = $gallery_folder_name
    ? 'images/' . rawurlencode($gallery_folder_name)
    : null;
$supported_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'];
$gd_available = extension_loaded('gd') && function_exists('imagecreatetruecolor');
$thumb_cache_dir = __DIR__ . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'gallery-thumbs';

/**
 * Generates and serves a cached thumbnail (max 560px wide) using PHP GD.
 * Falls back gracefully to the original image if GD is unavailable.
 */
if (isset($_GET['thumb']) && $gallery_root && is_dir($gallery_root)) {
    $req_folder = isset($_GET['folder']) && is_string($_GET['folder']) ? basename($_GET['folder']) : '';
    $req_file = isset($_GET['file']) && is_string($_GET['file']) ? basename($_GET['file']) : '';

    $real_root = realpath($gallery_root);
    $source_path = $real_root ? realpath($real_root . DIRECTORY_SEPARATOR . $req_folder . DIRECTORY_SEPARATOR . $req_file) : false;
    $ext = strtolower(pathinfo($req_file, PATHINFO_EXTENSION));

    if (
        !$source_path ||
        !$real_root ||
        strpos($source_path, $real_root . DIRECTORY_SEPARATOR) !== 0 ||
        !is_file($source_path) ||
        !in_array($ext, $supported_extensions, true)
    ) {
        http_response_code(404);
        exit;
    }

    $mtime = filemtime($source_path);
    $use_webp = $gd_available && function_exists('imagewebp');
    $out_ext = $use_webp ? 'webp' : 'jpg';
    $out_mime = $use_webp ? 'image/webp' : 'image/jpeg';

    if ($gd_available && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        if (!is_dir($thumb_cache_dir)) {
            @mkdir($thumb_cache_dir, 0755, true);
        }

        $cache_key = sha1($req_folder . '/' . $req_file . ':' . $mtime);
        $cache_path = $thumb_cache_dir . DIRECTORY_SEPARATOR . $cache_key . '.' . $out_ext;

        if (!is_file($cache_path) && is_dir($thumb_cache_dir) && is_writable($thumb_cache_dir)) {
            $src_img = null;
            if ($ext === 'jpg' || $ext === 'jpeg') {
                $src_img = @imagecreatefromjpeg($source_path);
            } elseif ($ext === 'png') {
                $src_img = @imagecreatefrompng($source_path);
            } elseif ($ext === 'gif') {
                $src_img = @imagecreatefromgif($source_path);
            } elseif ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
                $src_img = @imagecreatefromwebp($source_path);
            }

            if ($src_img) {
                $orig_w = imagesx($src_img);
                $orig_h = imagesy($src_img);
                $max_w = 560;

                if ($orig_w > $max_w && $orig_h > 0) {
                    $new_w = $max_w;
                    $new_h = (int) round(($orig_h / $orig_w) * $new_w);
                    $dst_img = imagecreatetruecolor($new_w, $new_h);
                    imagecopyresampled($dst_img, $src_img, 0, 0, 0, 0, $new_w, $new_h, $orig_w, $orig_h);
                    imagedestroy($src_img);
                } else {
                    $dst_img = $src_img;
                }

                if ($use_webp) {
                    @imagewebp($dst_img, $cache_path, 80);
                } else {
                    @imagejpeg($dst_img, $cache_path, 82);
                }
                imagedestroy($dst_img);
            }
        }

        if (is_file($cache_path)) {
            $etag = '"' . md5_file($cache_path) . '"';
            header('Content-Type: ' . $out_mime);
            header('Cache-Control: public, max-age=604800, immutable');
            header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($cache_path)) . ' GMT');
            header('ETag: ' . $etag);
            if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
                http_response_code(304);
                exit;
            }
            readfile($cache_path);
            exit;
        }
    }

    // Fallback: redirect to the original image
    $fallback_url = $gallery_url_root . '/' . rawurlencode($req_folder) . '/' . rawurlencode($req_file);
    header('Cache-Control: public, max-age=86400');
    header('Location: ' . $fallback_url, true, 302);
    exit;
}

$projects = [];

if ($gallery_root && is_dir($gallery_root)) {
    foreach (scandir($gallery_root) as $project_name) {
        if ($project_name === '.' || $project_name === '..') {
            continue;
        }

        $project_path = $gallery_root . DIRECTORY_SEPARATOR . $project_name;
        if (!is_dir($project_path)) {
            continue;
        }

        $images = [];
        foreach (scandir($project_path) as $file_name) {
            $file_path = $project_path . DIRECTORY_SEPARATOR . $file_name;
            $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!is_file($file_path) || !in_array($extension, $supported_extensions, true)) {
                continue;
            }

            $thumb_url = $gd_available
                ? 'galleria.php?thumb=1&folder=' . rawurlencode($project_name) . '&file=' . rawurlencode($file_name)
                : $gallery_url_root . '/' . rawurlencode($project_name) . '/' . rawurlencode($file_name);

            $images[] = [
                'name' => $file_name,
                'title' => pathinfo($file_name, PATHINFO_FILENAME),
                'url' => $gallery_url_root . '/' . rawurlencode($project_name) . '/' . rawurlencode($file_name),
                'thumb' => $thumb_url,
            ];
        }

        if (!$images) {
            continue;
        }

        usort($images, function ($left, $right) {
            return strnatcasecmp($left['name'], $right['name']);
        });

        $cover = $images[0]['thumb'];
        foreach ($images as $image) {
            if (strcasecmp(pathinfo($image['name'], PATHINFO_FILENAME), 'cover') === 0) {
                $cover = $image['thumb'];
                break;
            }
        }

        $projects[$project_name] = [
            'cover' => $cover,
            'images' => $images,
        ];
    }
}

uksort($projects, 'strnatcasecmp');

$requested_project = isset($_GET['project'])
    ? $_GET['project']
    : (isset($_GET['folder']) ? $_GET['folder'] : null);
$selected_project = is_string($requested_project) && isset($projects[$requested_project])
    ? $requested_project
    : null;
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valokuvagalleria - OH3AC</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">

</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="galleria-container content-container">
        <section id="gallery-project-index" <?php echo $selected_project !== null ? 'hidden' : ''; ?>>
            <header class="galleria-heading">
                <h1>Kuvagalleriat</h1>
                <p>Valitse projekti ja selaa sen kuvia.</p>
            </header>

            <?php if ($projects): ?>
                <div class="gallery-project-grid">
                    <?php $project_counter = 0; ?>
                    <?php foreach ($projects as $project_name => $project): ?>
                        <?php $is_eager_cover = $project_counter < 4; $project_counter++; ?>
                        <a class="gallery-project-card" href="galleria.php?folder=<?php echo rawurlencode($project_name); ?>" data-gallery-project="<?php echo htmlspecialchars($project_name, ENT_QUOTES, 'UTF-8'); ?>">
                            <span class="gallery-project-cover">
                                <img src="<?php echo htmlspecialchars($project['cover'], ENT_QUOTES, 'UTF-8'); ?>" alt="" width="400" height="250" loading="<?php echo $is_eager_cover ? 'eager' : 'lazy'; ?>"<?php echo $is_eager_cover ? ' fetchpriority="high"' : ''; ?> decoding="async">
                                <span class="gallery-project-count"><?php echo count($project['images']); ?> kuvaa</span>
                            </span>
                            <span class="gallery-project-name"><?php echo htmlspecialchars($project_name, ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php elseif ($gallery_root === null): ?>
                <p class="gallery-empty">Kuvagalleriakansiota images/galleria ei löytynyt.</p>
            <?php else: ?>
                <p class="gallery-empty">Projektikansioista ei löytynyt tuettuja kuvatiedostoja.</p>
            <?php endif; ?>
        </section>

        <div class="gallery-project-views">
            <?php foreach ($projects as $project_name => $project): ?>
                <section class="gallery-project-view" data-gallery-view="<?php echo htmlspecialchars($project_name, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected_project !== $project_name ? 'hidden' : ''; ?>>
                    <div class="gallery-project-toolbar">
                        <button type="button" class="gallery-back-link" data-gallery-back><span aria-hidden="true">←</span> Kaikki projektit</button>
                        <div>
                            <h1 tabindex="-1"><?php echo htmlspecialchars($project_name, ENT_QUOTES, 'UTF-8'); ?></h1>
                            <p><?php echo count($project['images']); ?> kuvaa</p>
                        </div>
                    </div>

                    <div class="gallery-photo-grid">
                        <?php foreach ($project['images'] as $image_index => $image): ?>
                            <figure class="gallery-photo-card">
                                <a href="<?php echo htmlspecialchars($image['url'], ENT_QUOTES, 'UTF-8'); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   data-gallery-item
                                   data-index="<?php echo (int) $image_index; ?>"
                                   data-src="<?php echo htmlspecialchars($image['url'], ENT_QUOTES, 'UTF-8'); ?>"
                                   data-caption="<?php echo htmlspecialchars($image['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                   data-alt="<?php echo htmlspecialchars($project_name . ' – ' . $image['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                   aria-label="Avaa kuva: <?php echo htmlspecialchars($image['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <img src="<?php echo htmlspecialchars($image['thumb'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($project_name . ' – ' . $image['title'], ENT_QUOTES, 'UTF-8'); ?>" width="400" height="300" loading="<?php echo $image_index < 4 ? 'eager' : 'lazy'; ?>"<?php echo $image_index < 4 ? ' fetchpriority="high"' : ''; ?> decoding="async">
                                </a>
                                <figcaption><?php echo htmlspecialchars($image['title'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="gallery-lightbox" class="gallery-lightbox" role="dialog" aria-modal="true" aria-label="Kuvan esikatselu" hidden>
        <div class="gallery-lightbox-dialog">
            <div class="gallery-lightbox-topbar">
                <div class="gallery-lightbox-meta">
                    <span id="gallery-lightbox-counter" class="gallery-lightbox-counter" aria-live="polite">1 / 1</span>
                    <p id="gallery-lightbox-caption" class="gallery-lightbox-caption"></p>
                </div>
                <button type="button" id="gallery-lightbox-close" class="gallery-lightbox-close" aria-label="Sulje">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div id="gallery-lightbox-stage" class="gallery-lightbox-stage">
                <button type="button" id="gallery-lightbox-prev" class="gallery-lightbox-nav gallery-lightbox-nav--prev" aria-label="Edellinen kuva">
                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                </button>

                <img id="gallery-lightbox-img" class="gallery-lightbox-img" src="" alt="">

                <button type="button" id="gallery-lightbox-next" class="gallery-lightbox-nav gallery-lightbox-nav--next" aria-label="Seuraava kuva">
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var projectIndex = document.getElementById('gallery-project-index');
            var projectLinks = document.querySelectorAll('[data-gallery-project]');
            var projectViews = document.querySelectorAll('[data-gallery-view]');

            function setProject(projectName, updateAddress) {
                var selectedView = null;
                projectViews.forEach(function (view) {
                    var isSelected = projectName !== null && view.dataset.galleryView === projectName;
                    view.hidden = !isSelected;
                    if (isSelected) selectedView = view;
                });

                projectIndex.hidden = projectName !== null;
                if (updateAddress) {
                    var nextUrl = window.location.pathname;
                    if (projectName !== null) nextUrl += '?folder=' + encodeURIComponent(projectName);
                    window.history.pushState({ project: projectName }, '', nextUrl);
                }

                if (selectedView) {
                    var heading = selectedView.querySelector('h1');
                    if (heading) heading.focus();
                    window.scrollTo(0, 0);
                } else {
                    var indexHeading = projectIndex.querySelector('h1');
                    if (indexHeading) indexHeading.focus();
                    window.scrollTo(0, 0);
                }
            }

            projectLinks.forEach(function (link) {
                link.addEventListener('click', function (event) {
                    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                    event.preventDefault();
                    setProject(link.dataset.galleryProject, true);
                });
            });

            document.querySelectorAll('[data-gallery-back]').forEach(function (button) {
                button.addEventListener('click', function () {
                    setProject(null, true);
                });
            });

            window.addEventListener('popstate', function () {
                var params = new URLSearchParams(window.location.search);
                setProject(params.get('project') || params.get('folder'), false);
            });

            // Lightbox / kuvien selaus
            var lightbox = document.getElementById('gallery-lightbox');
            var stage = document.getElementById('gallery-lightbox-stage');
            var lightboxImg = document.getElementById('gallery-lightbox-img');
            var counterEl = document.getElementById('gallery-lightbox-counter');
            var captionEl = document.getElementById('gallery-lightbox-caption');
            var closeBtn = document.getElementById('gallery-lightbox-close');
            var prevBtn = document.getElementById('gallery-lightbox-prev');
            var nextBtn = document.getElementById('gallery-lightbox-next');

            var currentItems = [];
            var currentIndex = 0;
            var lastTrigger = null;
            var touchStartX = null;

            function preloadImage(url) {
                if (!url) return;
                var img = new Image();
                img.src = url;
            }

            function renderImage(index) {
                if (!currentItems.length) return;
                var total = currentItems.length;
                currentIndex = (index + total) % total;
                var item = currentItems[currentIndex];

                lightboxImg.classList.add('is-loading');
                lightboxImg.onload = function () {
                    lightboxImg.classList.remove('is-loading');
                    if (total > 1) {
                        preloadImage(currentItems[(currentIndex + 1) % total].dataset.src);
                        preloadImage(currentItems[(currentIndex - 1 + total) % total].dataset.src);
                    }
                };
                lightboxImg.src = item.dataset.src;
                lightboxImg.alt = item.dataset.alt || item.dataset.caption || '';
                counterEl.textContent = (currentIndex + 1) + ' / ' + total;
                captionEl.textContent = item.dataset.caption || '';

                var hasMultiple = total > 1;
                prevBtn.hidden = !hasMultiple;
                nextBtn.hidden = !hasMultiple;
            }

            function openLightbox(items, index, trigger) {
                currentItems = items;
                lastTrigger = trigger || items[index] || null;
                renderImage(index);
                lightbox.hidden = false;
                document.body.classList.add('gallery-lightbox-open');
                requestAnimationFrame(function () {
                    lightbox.classList.add('is-open');
                    closeBtn.focus();
                });
            }

            function closeLightbox() {
                if (lightbox.hidden) return;
                var focusTarget = currentItems[currentIndex] || lastTrigger;
                lightbox.classList.remove('is-open');
                lightbox.hidden = true;
                document.body.classList.remove('gallery-lightbox-open');
                lightboxImg.removeAttribute('src');
                if (focusTarget && typeof focusTarget.focus === 'function') {
                    focusTarget.focus();
                }
            }

            document.querySelectorAll('[data-gallery-view]').forEach(function (view) {
                var items = Array.prototype.slice.call(view.querySelectorAll('[data-gallery-item]'));
                items.forEach(function (item, idx) {
                    item.addEventListener('click', function (event) {
                        if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                        event.preventDefault();
                        openLightbox(items, idx, item);
                    });
                });
            });

            prevBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                renderImage(currentIndex - 1);
            });

            nextBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                renderImage(currentIndex + 1);
            });

            closeBtn.addEventListener('click', closeLightbox);

            lightbox.addEventListener('click', function (event) {
                if (event.target === lightbox) {
                    closeLightbox();
                }
            });

            stage.addEventListener('click', function (event) {
                if (event.target === stage) {
                    closeLightbox();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (lightbox.hidden) return;
                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeLightbox();
                } else if (event.key === 'ArrowLeft' && currentItems.length > 1) {
                    event.preventDefault();
                    renderImage(currentIndex - 1);
                } else if (event.key === 'ArrowRight' && currentItems.length > 1) {
                    event.preventDefault();
                    renderImage(currentIndex + 1);
                }
            });

            stage.addEventListener('touchstart', function (event) {
                if (event.touches.length === 1) {
                    touchStartX = event.touches[0].clientX;
                }
            }, { passive: true });

            stage.addEventListener('touchend', function (event) {
                if (touchStartX === null || currentItems.length <= 1 || event.changedTouches.length !== 1) {
                    touchStartX = null;
                    return;
                }
                var deltaX = event.changedTouches[0].clientX - touchStartX;
                touchStartX = null;
                if (Math.abs(deltaX) >= 45) {
                    renderImage(deltaX < 0 ? currentIndex + 1 : currentIndex - 1);
                }
            }, { passive: true });
        })();
    </script>

    <?php include 'components/footer.php'; ?>
</body>
</html>
