<?php include 'includes/header.php'; ?>
<?php if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
} ?>
<?php $user = getUserNameById($_SESSION['user_id']); ?>
<?php include 'includes/navbar.php'; ?>
<main class="main">
    <aside class="main-left">
        <div class="profile">
            <img src="asset/images/default.png" alt="profile-picture">
            <p><?= $user['name'] ?></p>
        </div>
    </aside>
    <aside class="main-center">
        <div class="post-share">
            <form action="">
                <textarea name="share" id=""></textarea>
                <div class="actions">
                    <div class="attach">Attach:</div>
                    <div class=""><select name="" id="" class="post-restriction">
                            <option value="">Public</option>
                            <option value="">With Friends</option>
                            <option value="">Only Me</option>
                        </select>
                        <button>Share</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="post-content">
            <img src="asset/images/default.png" height="15" alt="">
        </div>
    </aside>
    <aside class="main-right">
        Side
    </aside>
</main>

<?php include 'includes/footer.php'; ?>