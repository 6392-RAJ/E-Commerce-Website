<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

include '../header.php'; ?>

<?php
$slug = $_GET['slug'] ?? '';
if ($slug === '') {
    die("Category slug is missing.");
}

$sql = "SELECT id,name,
            slug,
            description,
            image,
            status
        FROM category
        WHERE slug = ?
        AND status = '1'
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Category prepare error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $slug);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$category = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$category) {
    die("Category not found.");
}

$sql = "SELECT
            id,
            category_id,
            name,
            slug,
            description,
            image,
            status
        FROM sub_category
        WHERE category_id = ?
        AND status = '1'
        ORDER BY name ASC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Sub Category prepare error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $category['id']);
mysqli_stmt_execute($stmt);

$subQuery = mysqli_stmt_get_result($stmt);

?>


<section class="bg-white py-16 lg:py-24">

    <div class="mx-auto max-w-8xl px-6 lg:px-8">

        <div class="mb-12 text-center">

            <div class="mb-4 flex items-center justify-center gap-3">

                <span class="h-[2px] w-10 bg-red-600"></span>

                <span
                    class="text-[11px]
                           font-bold
                           uppercase
                           tracking-[0.3em]
                           text-red-600">
                    <?= htmlspecialchars($category['name']); ?>
                </span>

                <span class="h-[2px] w-10 bg-red-600"></span>

            </div>


            <h1
                class="text-3xl
                       font-extrabold
                       tracking-tight
                       text-slate-900
                       sm:text-4xl
                       lg:text-5xl">

                Explore Our

                <span class="text-red-600">
                    <?= htmlspecialchars($category['name']); ?>
                </span>

            </h1>


            <p class="mx-auto
                       mt-4
                       max-w-2xl
                       text-sm
                       leading-7
                       text-slate-500
                       sm:text-base">

                Discover our range of
                <?= htmlspecialchars($category['name']); ?>
                solutions designed for authentication,
                brand protection and product security.

            </p>

        </div>

        <div class="grid
                   grid-cols-1
                   gap-6
                   sm:grid-cols-2
                   lg:grid-cols-3">

            <?php

            $counter = 1;

            if (mysqli_num_rows($subQuery) > 0) {

                while ($sub = mysqli_fetch_assoc($subQuery)) {

            ?>

                    <a href="sub-sub-category.php?slug=<?= urlencode($sub['slug']); ?>"
                        class="group
                               flex
                               h-full
                               flex-col
                               overflow-hidden
                               rounded-2xl
                               border
                               border-slate-200
                               bg-white
                               transition-all
                               duration-500
                               hover:-translate-y-2
                               hover:border-red-500
                               hover:shadow-xl">

                        <div
                            class="relative
                                   h-60
                                   shrink-0
                                   overflow-hidden
                                   bg-slate-100"
                        >

                            <?php if (!empty($sub['image'])) { ?>

                                <img
                                    src="<?= BASE_URL; ?>sub_category/<?= htmlspecialchars($sub['image']); ?>"
                                    alt="<?= htmlspecialchars($sub['name']); ?>"
                                    class="h-full
                                           w-full
                                           object-cover
                                           transition-transform
                                           duration-700
                                           group-hover:scale-105"
                                >

                            <?php } else { ?>

                                <div
                                    class="flex
                                           h-full
                                           w-full
                                           items-center
                                           justify-center
                                           text-sm
                                           font-medium
                                           text-slate-400"
                                >

                                    No Image

                                </div>

                            <?php } ?>


                            <!-- NUMBER -->

                            <span
                                class="absolute
                                       left-4
                                       top-4
                                       rounded-full
                                       bg-white
                                       px-3
                                       py-1.5
                                       text-[10px]
                                       font-bold
                                       uppercase
                                       tracking-widest
                                       text-red-600
                                       shadow">

                                <?= str_pad($counter, 2, '0', STR_PAD_LEFT); ?>

                            </span>

                        </div>

                        <div class="flex
                                   flex-1
                                   flex-col
                                   p-6">


                            <!-- Category Name -->

                            <span
                                class="text-[10px]
                                       font-bold
                                       uppercase
                                       tracking-[0.2em]
                                       text-red-600"
                            >

                                <?= htmlspecialchars($category['name']); ?>

                            </span>


                            <!-- Sub Category Name -->

                            <h2
                                class="mt-2
                                       text-xl
                                       font-extrabold
                                       text-slate-900"
                            >

                                <?= htmlspecialchars($sub['name']); ?>

                            </h2>


                            <!-- Description -->

                            <p class="mt-3
                                       flex-1
                                       text-sm
                                       leading-6
                                       text-slate-500">

                                <?php
                                    if (!empty($sub['description'])) {
                                    
                                        echo htmlspecialchars(
                                            mb_strimwidth(
                                                strip_tags($sub['description']),
                                                0,
                                                200,
                                                '...'
                                            )
                                        );
                                    
                                    } else {
                                    
                                        echo 'Explore products available in this category.';
                                    
                                    }
                                ?>

                            </p>


                            <!-- Explore -->

                            <div class="mt-6
                                       flex
                                       items-center
                                       gap-2
                                       text-sm
                                       font-bold
                                       text-red-600">

                                Explore Sub Sub Category

                                <span
                                    class="material-symbols-outlined
                                           text-[18px]
                                           transition-transform
                                           duration-300
                                           group-hover:translate-x-1"
                                >
                                    arrow_forward
                                </span>

                            </div>


                        </div>

                    </a>


            <?php

                    $counter++;

                }

            } else {

            ?>

                <div class="col-span-full
                           rounded-2xl
                           border
                           border-slate-200
                           bg-slate-50
                           px-6
                           py-16
                           text-center">

                    <span
                        class="material-symbols-outlined
                               text-5xl
                               text-slate-300"
                    >
                        inventory_2
                    </span>


                    <h3
                        class="mt-4
                               text-lg
                               font-bold
                               text-slate-700"
                    >
                        No Sub Categories Found
                    </h3>


                    <p
                        class="mt-2
                               text-sm
                               text-slate-500"
                    >
                        There are currently no active sub-categories
                        available under this category.
                    </p>

                </div>

 
            <?php

            }

            ?>

        </div>

    </div>

</section>


<?php

mysqli_stmt_close($stmt);

include '../footer.php';

?>