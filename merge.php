<?php
$gp = file_get_contents('gerenciar_projetos.backup.php');
$ep = file_get_contents('editar_perfil.backup.php');

// Extract PHP backend logic from EP
preg_match('/if \(\$_SERVER\[\'REQUEST_METHOD\'\] === \'POST\'\) \{(.*?)\s+header/s', $ep, $ep_logic);
$ep_backend = 'if (isset($_POST[\'salvar_perfil\'])) {' . $ep_logic[1] . '} else';

// Extract HTML from EP
preg_match('/<form method="POST" enctype="multipart\/form-data" class="space-y-5">(.*?)<\/form>/s', $ep, $ep_form);
$ep_html = '<div class="max-w-xl mx-auto glass p-6 sm:p-10 rounded-2xl border border-white/10"><form method="POST" enctype="multipart/form-data" class="space-y-5"><input type="hidden" name="tab" value="perfil"><input type="hidden" name="salvar_perfil" value="1">' . $ep_form[1] . '</form></div>';

// Replace things in GP
$new_gp = str_replace('if ($_SERVER[\'REQUEST_METHOD\'] === \'POST\') {', 'if ($_SERVER[\'REQUEST_METHOD\'] === \'POST\') { ' . $ep_backend, $gp);
$new_gp = str_replace('$activeTab = $_POST[\'tab\'] ?? $_GET[\'tab\'] ?? \'projetos\';', '$activeTab = $_POST[\'tab\'] ?? $_GET[\'tab\'] ?? \'perfil\';', $new_gp);
$new_gp = str_replace('gerenciar_projetos.php', 'paineladm.php', $new_gp);

// Add perfil variable fetch
$new_gp = str_replace('$projetos = $pdo->query', '$perfil = $pdo->query("SELECT * FROM perfil WHERE id=1")->fetch();'."\n".'$projetos = $pdo->query', $new_gp);

// Add previewImage JS
$new_gp = str_replace('function closeAllMenus() {', 'function previewImage(input) { if (input.files && input.files[0]) { const reader = new FileReader(); reader.onload = (e) => { document.getElementById(\'preview\').src = e.target.result; }; reader.readAsDataURL(input.files[0]); } }'."\n".'        function closeAllMenus() {', $new_gp);

// Add Tab for Perfil
$perfil_tab = '<a href="?tab=perfil" class="px-5 py-2.5 rounded-xl glass text-xs font-bold uppercase tracking-widest transition-all <?php echo $activeTab === \'perfil\' ? \'tab-active\' : \'text-slate-400 hover:text-white\'; ?>"><i class="fa-solid fa-user mr-1"></i> Perfil</a>';
$new_gp = str_replace('<div class="flex flex-wrap gap-3 mb-8 justify-center">', '<div class="flex flex-wrap gap-3 mb-8 justify-center">' . "\n            " . $perfil_tab, $new_gp);

// Add Perfil Section
$perfil_section = '<!-- ===== PERFIL TAB ===== --> <?php if ($activeTab === \'perfil\'): ?>' . $ep_html . '<?php endif; ?>';
$new_gp = str_replace('<!-- ===== PROJETOS TAB ===== -->', $perfil_section . "\n\n        " . '<!-- ===== PROJETOS TAB ===== -->', $new_gp);

file_put_contents('paineladm.php', $new_gp);
echo 'paineladm.php criado com sucesso.';
