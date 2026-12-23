    </main>
  </div>
</div>
<script src="<?= e(assetUrl("../js/app.js")) ?>"></script>
<?php if (!empty($extraScripts)): ?>
  <?php foreach ($extraScripts as $scriptPath): ?>
    <script src="<?= e(assetUrl($scriptPath)) ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
