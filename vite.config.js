import { defineConfig, loadEnv } from "vite";
import vue from "@vitejs/plugin-vue";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const packageDir = path.dirname(fileURLToPath(import.meta.url));

/**
 * The Bagisto root: the first ancestor holding both `artisan` and `public`, since the package may
 * sit in `vendor/`, `packages/` or a standalone clone. Set `BAGISTO_ROOT` when it lives outside
 * the application tree.
 */
const findAppRoot = () => {
    if (process.env.BAGISTO_ROOT) {
        return path.resolve(process.env.BAGISTO_ROOT);
    }

    let dir = packageDir;

    while (
        ! fs.existsSync(path.join(dir, "artisan"))
        || ! fs.existsSync(path.join(dir, "public"))
    ) {
        const parent = path.dirname(dir);

        if (parent === dir) {
            throw new Error(
                `Could not find the Bagisto root above "${packageDir}". Set BAGISTO_ROOT to its path.`
            );
        }

        dir = parent;
    }

    return dir;
};

export default defineConfig(({ mode }) => {
    const envDir = findAppRoot();

    const publicDir = path.join(envDir, "public");

    Object.assign(process.env, loadEnv(mode, envDir));

    return {
        build: {
            emptyOutDir: true,
        },

        envDir,

        server: {
            host: process.env.VITE_HOST || "localhost",
            port: process.env.VITE_PORT || 5173,
            cors: true,
        },

        plugins: [
            vue(),

            tailwindcss(),

            laravel({
                hotFile: path.join(publicDir, "delivery-time-slot-default-vite.hot"),
                publicDirectory: path.relative(packageDir, publicDir),
                buildDirectory: "themes/delivery-time-slot/build",
                input: [
                    "src/Resources/assets/css/app.css",
                    "src/Resources/assets/css/admin.css",
                    "src/Resources/assets/js/app.js",
                ],
                refresh: true,
            }),
        ],

        experimental: {
            renderBuiltUrl(filename, { hostType }) {
                if (hostType === "css") {
                    return path.basename(filename);
                }
            },
        },
    };
});
