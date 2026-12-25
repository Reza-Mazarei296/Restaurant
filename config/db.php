<?php
/**
 * SQLite connection + schema bootstrap + seed data.
 * Zero-config: the .sqlite file is created on first run.
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dbPath = __DIR__ . '/../database/blazebun.sqlite';
    $isNew = !file_exists($dbPath);

    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    migrate($pdo);
    if ($isNew) {
        seed($pdo);
    }

    return $pdo;
}

function migrate(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            phone TEXT,
            address TEXT,
            password_hash TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'client',
            is_verified INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS otp_codes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            code TEXT NOT NULL,
            purpose TEXT NOT NULL,
            expires_at TEXT NOT NULL,
            used INTEGER NOT NULL DEFAULT 0,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT NOT NULL UNIQUE,
            name TEXT NOT NULL,
            sort_order INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS menu_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NOT NULL,
            name TEXT NOT NULL,
            description TEXT,
            price REAL NOT NULL,
            image TEXT,
            tag TEXT,
            rating REAL DEFAULT 4.5,
            is_available INTEGER NOT NULL DEFAULT 1,
            is_featured INTEGER NOT NULL DEFAULT 0,
            sort_order INTEGER DEFAULT 0,
            FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS byo_options (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            group_name TEXT NOT NULL,
            group_label TEXT NOT NULL,
            label TEXT NOT NULL,
            price_delta REAL NOT NULL DEFAULT 0,
            input_type TEXT NOT NULL,
            sort_order INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            status TEXT NOT NULL DEFAULT 'pending',
            fulfillment TEXT NOT NULL DEFAULT 'pickup',
            subtotal REAL NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS order_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            menu_item_id INTEGER,
            name TEXT NOT NULL,
            unit_price REAL NOT NULL,
            qty INTEGER NOT NULL,
            note TEXT,
            FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
            FOREIGN KEY(menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
        );
    ");
}

function seed(PDO $pdo): void
{
    $categories = [
        ['burgers', 'Burgers', 1],
        ['hot-dogs', 'Hot Dogs', 2],
        ['sausage-rolls', 'Sausage Bites', 3],
        ['fries-sides', 'Fries & Sides', 4],
        ['shakes-drinks', 'Shakes & Drinks', 5],
    ];
    $catStmt = $pdo->prepare('INSERT INTO categories (slug, name, sort_order) VALUES (?, ?, ?)');
    $catIds = [];
    foreach ($categories as [$slug, $name, $order]) {
        $catStmt->execute([$slug, $name, $order]);
        $catIds[$slug] = $pdo->lastInsertId();
    }

    $items = [
        ['burgers', 'The Blaze Classic', 'Smashed beef patty, aged cheddar, lettuce, tomato, pickles, house Blaze sauce, toasted brioche.', 8.95, 'assets/images/category-01.png', null, 4.8, 1, 0],
        ['burgers', 'Smokehouse Bacon Stack', 'Double patty, applewood bacon, smoked gouda, crispy onions, BBQ drizzle.', 10.95, 'assets/images/special-03.jpg', 'Best Seller', 5.0, 2, 1],
        ['burgers', 'Inferno Ghost Pepper', 'Pepper-jack, jalapeños, ghost pepper hot sauce, chipotle mayo.', 11.25, 'assets/images/cheeseburger-bacon-fries-lygoqr48.jpg', 'Spicy', 4.6, 3, 1],
        ['burgers', 'Double Trouble Smash', 'Two smashed patties, double cheddar, grilled onion, Blaze sauce.', 9.50, 'assets/images/about-bg.png', 'New', 4.9, 4, 0],
        ['burgers', 'Mushroom Swiss Melt', 'Sautéed mushrooms, melted swiss, garlic aioli, toasted brioche.', 9.75, 'assets/images/pexels-photo-2983098.png', null, 4.5, 5, 0],
        ['burgers', 'Garden Veggie Burger', 'Plant-based patty, avocado, sprouts, chipotle vegan mayo.', 8.75, 'assets/images/category-01.png', 'Veg', 4.4, 6, 0],
        ['hot-dogs', 'Chili Cheese Dog', 'All-beef frank, house chili, cheddar, diced onions.', 7.25, 'assets/images/category-02.png', null, 4.4, 1, 1],
        ['hot-dogs', 'New York Street Dog', 'Spicy brown mustard, sauerkraut, relish.', 6.75, 'assets/images/category-02.png', null, 4.3, 2, 0],
        ['hot-dogs', 'BBQ Bacon Dog', 'Bacon weave, BBQ sauce, crispy fried onions.', 7.50, 'assets/images/category-02.png', null, 4.7, 3, 0],
        ['sausage-rolls', 'Smoked Sausage Trio', 'Three smoked pork sausages with a honey-mustard dip.', 6.95, 'assets/images/category-03.png', null, 4.5, 1, 0],
        ['sausage-rolls', 'Beer-Braised Bratwurst Bites', 'Sliced bratwurst, braised onions, stone-ground mustard.', 7.25, 'assets/images/category-03.png', null, 4.4, 2, 0],
        ['fries-sides', 'Classic Cut Fries', 'Hand-cut potatoes, double-fried, sea salt.', 3.95, 'assets/images/category-04.png', null, 4.5, 1, 0],
        ['fries-sides', 'Loaded Blaze Fries', 'Cheddar, bacon bits, scallions, house Blaze sauce.', 6.50, 'assets/images/category-04.png', null, 4.9, 2, 1],
        ['fries-sides', 'Sweet Potato Wedges', 'Crispy wedges with a cinnamon-chipotle dust.', 4.50, 'assets/images/category-04.png', null, 4.4, 3, 0],
        ['fries-sides', 'Beer-Battered Onion Rings', 'Thick-cut onions, crispy beer batter, ranch dip.', 5.25, 'assets/images/special-02.jpg', null, 4.4, 4, 0],
        ['shakes-drinks', 'Chocolate Fudge Shake', 'Thick hand-spun shake, whipped cream, cocoa dust.', 6.25, 'assets/images/today-03.png', null, 4.9, 1, 1],
        ['shakes-drinks', 'Vanilla Bean Shake', 'Classic vanilla bean, whipped cream.', 6.25, 'assets/images/today-03.png', null, 4.5, 2, 0],
        ['shakes-drinks', 'Strawberry Dream Shake', 'Real strawberry purée, whipped cream.', 6.25, 'assets/images/today-03.png', null, 4.5, 3, 0],
        ['shakes-drinks', 'Craft Root Beer Float', 'Craft root beer, vanilla ice cream.', 5.75, 'assets/images/today-03.png', null, 4.5, 4, 0],
        ['shakes-drinks', 'Fountain Soda', 'Free refills when you dine in.', 2.75, 'assets/images/category-04.png', null, 4.0, 5, 0],
    ];
    $itemStmt = $pdo->prepare('INSERT INTO menu_items (category_id, name, description, price, image, tag, rating, sort_order, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($items as [$catSlug, $name, $desc, $price, $image, $tag, $rating, $order, $featured]) {
        $itemStmt->execute([$catIds[$catSlug], $name, $desc, $price, $image, $tag, $rating, $order, $featured]);
    }

    $byo = [
        ['bun', 'Choose Your Bun', 'Brioche Bun', 0, 'radio', 1],
        ['bun', 'Choose Your Bun', 'Pretzel Bun', 0.75, 'radio', 2],
        ['bun', 'Choose Your Bun', 'Lettuce Wrap', 0, 'radio', 3],
        ['patty', 'Choose Your Patty', 'Single Beef Smash', 0, 'radio', 1],
        ['patty', 'Choose Your Patty', 'Double Beef Smash', 3.00, 'radio', 2],
        ['patty', 'Choose Your Patty', 'Grilled Chicken', 1.50, 'radio', 3],
        ['patty', 'Choose Your Patty', 'Plant-Based Patty', 2.00, 'radio', 4],
        ['cheese', 'Choose Your Cheese', 'No Cheese', 0, 'radio', 1],
        ['cheese', 'Choose Your Cheese', 'Cheddar', 1.00, 'radio', 2],
        ['cheese', 'Choose Your Cheese', 'Swiss', 1.00, 'radio', 3],
        ['cheese', 'Choose Your Cheese', 'Pepper Jack', 1.00, 'radio', 4],
        ['topping', 'Add Toppings', 'Lettuce', 0, 'checkbox', 1],
        ['topping', 'Add Toppings', 'Tomato', 0, 'checkbox', 2],
        ['topping', 'Add Toppings', 'Red Onion', 0, 'checkbox', 3],
        ['topping', 'Add Toppings', 'Pickles', 0, 'checkbox', 4],
        ['topping', 'Add Toppings', 'Grilled Mushrooms', 0, 'checkbox', 5],
        ['topping', 'Add Toppings', 'Jalapeños', 0, 'checkbox', 6],
        ['topping', 'Add Toppings', 'Bacon', 1.50, 'checkbox', 7],
        ['topping', 'Add Toppings', 'Crispy Onions', 0.75, 'checkbox', 8],
        ['sauce', 'Pick Your Sauce', 'Blaze Sauce', 0, 'checkbox', 1],
        ['sauce', 'Pick Your Sauce', 'Garlic Aioli', 0, 'checkbox', 2],
        ['sauce', 'Pick Your Sauce', 'BBQ Sauce', 0, 'checkbox', 3],
        ['sauce', 'Pick Your Sauce', 'Chipotle Mayo', 0, 'checkbox', 4],
        ['sauce', 'Pick Your Sauce', 'Honey Mustard', 0, 'checkbox', 5],
    ];
    $byoStmt = $pdo->prepare('INSERT INTO byo_options (group_name, group_label, label, price_delta, input_type, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($byo as [$group, $groupLabel, $label, $delta, $type, $order]) {
        $byoStmt->execute([$group, $groupLabel, $label, $delta, $type, $order]);
    }

    // Default admin account — change this password after first login.
    $adminHash = password_hash('BlazeAdmin!2026', PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO users (name, email, password_hash, role, is_verified) VALUES (?, ?, ?, ?, 1)')
        ->execute(['Admin', 'admin@blazeandbun.com', $adminHash, 'admin']);
}
