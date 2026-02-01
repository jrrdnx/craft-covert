import { defineConfig, loadEnv } from 'vite';

// https://vitejs.dev/config/
export default defineConfig(({ command, mode }) => {
    return {
        base: command === 'serve' ? '' : '/dist/',
        build: {
            emptyOutDir: true,
            manifest: false,
            outDir: './dist/',
            rollupOptions: {
                input: {
                    Covert: './src/ts/Covert.ts',
                    'Covert.css': './src/scss/Covert.scss',
                },
                output: {
                    assetFileNames: (assetInfo) => {
                        return 'css/[name].[ext]';
                    },
                    entryFileNames: (chunkInfo) => {
                        return 'js/[name].js';
                    },
                    sourcemap: false,
                },
            },
        },
    };
});
