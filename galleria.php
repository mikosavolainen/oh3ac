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

            $images[] = [
                'name' => $file_name,
                'title' => pathinfo($file_name, PATHINFO_FILENAME),
                'url' => $gallery_url_root . '/' . rawurlencode($project_name) . '/' . rawurlencode($file_name),
            ];
        }

        if (!$images) {
            continue;
        }

        usort($images, function ($left, $right) {
            return strnatcasecmp($left['name'], $right['name']);
        });

        $cover = $images[0]['url'];
        foreach ($images as $image) {
            if (strcasecmp(pathinfo($image['name'], PATHINFO_FILENAME), 'cover') === 0) {
                $cover = $image['url'];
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
                    <?php foreach ($projects as $project_name => $project): ?>
                        <a class="gallery-project-card" href="galleria.php?folder=<?php echo rawurlencode($project_name); ?>" data-gallery-project="<?php echo htmlspecialchars($project_name, ENT_QUOTES, 'UTF-8'); ?>">
                            <span class="gallery-project-cover">
                                <img src="<?php echo htmlspecialchars($project['cover'], ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy" decoding="async">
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
                        <?php foreach ($project['images'] as $image): ?>
                            <figure class="gallery-photo-card">
                                <a href="<?php echo htmlspecialchars($image['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Avaa kuva: <?php echo htmlspecialchars($image['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <img src="<?php echo htmlspecialchars($image['url'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($project_name . ' – ' . $image['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async">
                                </a>
                                <figcaption><?php echo htmlspecialchars($image['title'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </main>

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
        })();
    </script>

    <?php include 'components/footer.php'; ?>
</body>
</html>
