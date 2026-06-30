<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\BioModel;

class BioController extends Controller {
    private $bioModel;

    public function __construct() {
        $this->bioModel = new BioModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $pages = $this->bioModel->getUserPages($_SESSION['user_id']);
        $this->view('dashboard/bio', ['title' => 'Link in Bio Pages', 'pages' => $pages]);
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $this->verifyCsrfOrDie();

        $alias = $_POST['alias'] ?? substr(md5(uniqid()), 0, 8);
        $title = $_POST['title'] ?? 'My Bio Page';

        $full_alias = 'bio-' . $alias;

        if ($this->bioModel->findByAlias($full_alias)) {
            die("Alias already in use. Go back and try another.");
        }

        // Default layout JSON
        $default_content = json_encode([
            'profile_image' => 'https://via.placeholder.com/150',
            'description' => 'Welcome to my links!',
            'links' => [
                ['title' => 'My Website', 'url' => 'https://example.com', 'icon' => 'globe']
            ]
        ]);

        $this->bioModel->create([
            'user_id' => $_SESSION['user_id'],
            'alias' => $full_alias,
            'title' => $title,
            'content' => $default_content
        ]);

        $this->redirect('/bio-pages');
    }

    public function edit($alias) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $page = $this->bioModel->findByAlias($alias);
        if (!$page || $page['user_id'] != $_SESSION['user_id']) {
            http_response_code(404);
            die("Bio page not found or unauthorized.");
        }

        $content = json_decode($page['content'], true);
        $this->view('dashboard/bio_edit', [
            'title' => 'Edit Bio Page - ' . $page['title'],
            'page' => $page,
            'content' => $content
        ]);
    }

    public function update($alias) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        $this->verifyCsrfOrDie();

        $page = $this->bioModel->findByAlias($alias);
        if (!$page || $page['user_id'] != $_SESSION['user_id']) {
            http_response_code(404);
            die("Bio page not found or unauthorized.");
        }

        $title = $_POST['title'] ?? $page['title'];
        $profile_image = $_POST['profile_image'] ?? '';
        $description = $_POST['description'] ?? '';

        $links = [];
        if (!empty($_POST['link_title']) && is_array($_POST['link_title'])) {
            foreach ($_POST['link_title'] as $i => $linkTitle) {
                if (!empty($linkTitle) && !empty($_POST['link_url'][$i])) {
                    $links[] = [
                        'title' => $linkTitle,
                        'url' => $_POST['link_url'][$i],
                        'icon' => $_POST['link_icon'][$i] ?? 'link'
                    ];
                }
            }
        }

        $content = json_encode([
            'profile_image' => $profile_image,
            'description' => $description,
            'links' => $links
        ]);

        $this->bioModel->update($page['id'], [
            'title' => $title,
            'content' => $content
        ]);

        $this->redirect('/bio-pages/edit/' . $alias . '?success=1');
    }

    public function show($alias) {
        // Our route is '/bio-{alias}', so $alias here does not contain the 'bio-' prefix.
        // But we save it in the DB with the 'bio-' prefix to avoid collision with standard links.
        $page = $this->bioModel->findByAlias('bio-' . $alias);

        if (!$page) {
            http_response_code(404);
            die("Bio page not found.");
        }

        $content = json_decode($page['content'], true);
        $this->view('front/bio_render', [
            'title' => $page['title'],
            'page' => $page,
            'content' => $content
        ]);
    }
}
