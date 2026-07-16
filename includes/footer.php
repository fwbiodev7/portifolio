    <!-- ===================== FOOTER ===================== -->
    <footer class="border-t border-white/5 bg-dark-950/80 backdrop-blur-2xl pt-16 pb-8 mt-16">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-8 mb-12">
                <div class="text-left lg:text-center">
                    <h3 class="text-2xl font-black tracking-tighter text-white mb-1"><?php echo isset($nome_perfil) ? $nome_perfil : ''; ?></h3>
                    <p class="text-slate-500 text-sm font-medium"><?php echo isset($subtitulo) ? $subtitulo : ''; ?></p>
                </div>
                
                <div class="flex gap-4">
                    <?php if (!empty($github)): ?>
                    <a href="<?php echo htmlspecialchars($github); ?>" target="_blank" class="w-10 h-10 rounded-xl glass-subtle flex items-center justify-center text-slate-400 hover:text-white hover:border-primary/50 transition-all hover:-translate-y-1">
                        <i class="fa-brands fa-github"></i>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($linkedin)): ?>
                    <a href="<?php echo htmlspecialchars($linkedin); ?>" target="_blank" class="w-10 h-10 rounded-xl glass-subtle flex items-center justify-center text-slate-400 hover:text-white hover:border-blue-500/50 transition-all hover:-translate-y-1">
                        <i class="fa-brands fa-linkedin"></i>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($instagram)): ?>
                    <a href="<?php echo htmlspecialchars($instagram); ?>" target="_blank" class="w-10 h-10 rounded-xl glass-subtle flex items-center justify-center text-slate-400 hover:text-white hover:border-pink-500/50 transition-all hover:-translate-y-1">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-600 text-xs font-medium">
                    &copy; <?php echo date('Y'); ?> <?php echo isset($nome_perfil) ? $nome_perfil : ''; ?>. Todos os direitos reservados.
                </p>
                <p class="text-slate-700 text-xs font-mono">
                    Feito com <i class="fa-solid fa-heart text-red-500/50 text-[8px]"></i> PHP + SQLite + Tailwind
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts Extraídos -->
    <script src="assets/js/lightning.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
