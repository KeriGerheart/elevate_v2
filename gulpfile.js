const gulp = require("gulp");
const gulpIf = require("gulp-if");
const browserSync = require("browser-sync").create();
const uglify = require("gulp-uglify-es").default;
const imagemin = require("gulp-imagemin");
const concat = require("gulp-concat");
const jsImport = require("gulp-js-import");
const sourcemaps = require("gulp-sourcemaps");
const clean = require("gulp-clean");
const isProd = process.env.NODE_ENV === "prod";
const order = require("gulp-order");
const cleanCSS = require("gulp-clean-css");
const postcss = require("gulp-postcss");
const atImport = require("postcss-import");

// Configuration file. Example usage available in README.
var cfg = require("./gulpconfig.json");

// Fonts //
function fonts() {
    return Promise.resolve();
}

// CSS //
function css() {
    return gulp
        .src("src/css/style.css")
        .pipe(gulpIf(!isProd, sourcemaps.init()))
        .pipe(postcss([atImport(), require("tailwindcss"), require("autoprefixer")]))
        .pipe(cleanCSS())
        .pipe(gulpIf(!isProd, sourcemaps.write(".")))
        .pipe(gulp.dest("./css/"));
}

// JS //
function js() {
    return gulp
        .src([
            "node_modules/alpinejs/dist/cdn.min.js",
            "node_modules/aos/dist/aos.js",

            "src/js/core/site-shell.js",
            "src/js/core/mobile-nav.js",
            "src/js/core/acf-fixes.js",

            "src/js/features/events-list.js",
            "src/js/features/events-modal.js",
            "src/js/features/events-rsvp.js",
            "src/js/features/attendees-modal.js",
            "src/js/features/referral-form.js",

            "src/js/custom.js",
        ])
        .pipe(concat("all.js"))
        .pipe(gulpIf(isProd, uglify()))
        .pipe(gulp.dest("./js"));
}

// Img //
function img() {
    return gulp.src("src/img/*").pipe(gulpIf(isProd, imagemin())).pipe(gulp.dest("./img/"));
}

// Serve //
function serve() {
    browserSync.init(cfg.browserSyncOptions);
}

// Serve //
function browserSyncReload(done) {
    browserSync.reload();
    done();
}

// Serve //
function watchFiles() {
    gulp.watch(["*.php", "includes/**/*.php", "inc/**/*.php", "page-templates/**/*.php"], browserSyncReload);
    gulp.watch("src/**/*.css", gulp.series(css, browserSyncReload));
    gulp.watch("src/**/*.js", gulp.series(js, browserSyncReload));
    gulp.watch("src/img/**/*.*", gulp.series(img, browserSyncReload));
    return;
}

// Clean //
function del() {
    return gulp.src(["css/*", "js/*"], { read: false, allowEmpty: true }).pipe(clean());
}

exports.css = css;
exports.fonts = fonts;
exports.js = js;
exports.del = del;
exports.serve = gulp.parallel(css, js, img, watchFiles, serve);
exports.default = gulp.series(fonts, del, css, js, img);
