<?php
include("./config/db.php");

?>
 <!-- Artist List -->
        <h2>Existing Artists</h2>
        <div class="artist-list">
        <?php
        $result = $conn->query("SELECT * FROM artist_profiles ORDER BY id DESC");
        while ($artist = $result->fetch_assoc()):
            $sm = json_decode($artist['social_media'], true);
            $img_path = !empty($artist['profile_image']) ? "./assets/BACKSTAGE_PICTURES/" . $artist['profile_image'] : "./assets/BACKSTAGE_PICTURES/default_artist.png";
        ?>
            <div class="artist-card">
                <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($artist['artist_name']) ?>">
                <h4><?= htmlspecialchars($artist['artist_name']) ?></h4>
                <p><strong>Genre:</strong> <?= htmlspecialchars($artist['genre']) ?></p>
                <p><strong>Fee:</strong> R<?= number_format($artist['booking_fee'],2) ?></p>
                <p><strong>Endorsements:</strong> <?= htmlspecialchars($artist['endorsement']) ?></p>
                <p><strong>Bio:</strong> <?= nl2br(htmlspecialchars($artist['bio'])) ?></p>

                <div class="artist-social">
                    <?php if($sm) foreach($sm as $key => $link):
                        if(!empty($link)):
                            $icon = match(strtolower($key)){
                                'tiktok' => "fa-brands fa-tiktok",
                                'twitter' => "fa-brands fa-twitter",
                                'instagram' => "fa-brands fa-instagram",
                                'youtube' => "fa-brands fa-youtube",
                                'applemusic' => "fa-brands fa-apple",
                                'spotify' => "fa-brands fa-spotify",
                                default => ""
                            };
                            if($icon): ?>
                                <a href="<?= htmlspecialchars($link) ?>" target="_blank"><i class="<?= $icon ?>"></i></a>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="actions">
                    <a href="?edit_id=<?= $artist['id'] ?>"><i class="fa fa-edit"></i></a>
                    <a href="?delete_id=<?= $artist['id'] ?>" onclick="return confirm('Delete this artist?');"><i class="fa fa-trash"></i></a>
                </div>
            </div>
        <?php endwhile; ?>
        </div>

    </div>
<style>
body { font-family: Arial; padding: 20px; background: #f4f4f4; }
.container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 12px; }
.form-group { margin-bottom: 15px; }
label { display: block; margin-bottom: 5px; font-weight: bold; }
input[type="text"], input[type="url"], input[type="number"], select, textarea { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; }
textarea { resize: vertical; min-height: 80px; }
.submit-btn { background: #e0123f; color: white; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
.submit-btn:hover { background: #c81038; }
.alert { padding: 12px; margin-bottom: 15px; border-radius: 6px; }
.alert-success { background: #d4edda; color: #155724; }
.alert-error { background: #f8d7da; color: #721c24; }

.artist-list { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 30px; }
.artist-card { background: #fafafa; padding: 15px; border: 1px solid #ddd; border-radius: 10px; width: 220px; text-align: center; position: relative; }
.artist-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
.artist-card h4 { margin: 5px 0; }
.artist-card p { font-size: 14px; margin: 2px 0; }
.artist-card .actions { margin-top: 10px; }
.artist-card .actions a { margin: 0 5px; color: #e0123f; text-decoration: none; }
.artist-social a { margin-right:5px; font-size:18px; color:#000; }
</style>