<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Товары</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f7f7f9; color: #222; }
        .container { max-width: 1100px; margin: 0 auto; }
        .card { background: #fff; border-radius: 10px; padding: 16px; box-shadow: 0 2px 10px rgba(0,0,0,.06); margin-bottom: 16px; }
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end; }
        label { display: block; font-size: 13px; margin-bottom: 6px; color: #555; }
        input, select, button { width: 100%; padding: 9px; border: 1px solid #d8d8de; border-radius: 8px; font-size: 14px; box-sizing: border-box; }
        button { cursor: pointer; background: #2f6fed; color: #fff; border: none; }
        .secondary {
            background: #dc3545;
            color: #fff;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease-in-out;
        }
        .secondary:hover {
            background: #b02a37;
        }
        .secondary:active {
            background: #8f222d;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #ececf1; font-size: 14px; }
        th { color: #666; font-weight: 600; }
        .stock-yes { color: #0f8f3f; font-weight: 600; }
        .stock-no { color: #b53a2d; font-weight: 600; }
        .pagination { margin-top: 16px; display: flex; justify-content: center; }
        .pagination-nav { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: center; }
        .pagination-info { font-size: 13px; color: #666; }
        .pagination-list { margin: 0; padding: 0; list-style: none; display: flex; align-items: center; gap: 6px; }
        .pagination-item { display: inline-flex; }
        .pagination-link {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #d8d8de;
            border-radius: 8px;
            text-decoration: none;
            color: #2d2d32;
            background: #fff;
            font-size: 14px;
            line-height: 1;
            box-sizing: border-box;
        }
        .pagination-item:not(.disabled):not(.active) .pagination-link:hover { background: #f1f4fb; border-color: #b9c8f2; }
        .pagination-item.active .pagination-link { background: #2f6fed; color: #fff; border-color: #2f6fed; font-weight: 600; }
        .pagination-item.disabled .pagination-link { color: #9ca3af; background: #f3f4f6; border-color: #e5e7eb; pointer-events: none; }
    </style>
</head>
<body>
<div class="container">
    <h1>Товары</h1>
    <p>API endpoint: <code>/api/products</code></p>

    <div class="card">
        <form method="GET" action="{{ route('products.index') }}">
            <div>
                <label for="q">Поиск (q)</label>
                <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Название товара">
            </div>
            <div>
                <label for="price_from">Цена от</label>
                <input type="number" step="0.01" min="0" id="price_from" name="price_from" value="{{ request('price_from') }}">
            </div>
            <div>
                <label for="price_to">Цена до</label>
                <input type="number" step="0.01" min="0" id="price_to" name="price_to" value="{{ request('price_to') }}">
            </div>
            <div>
                <label for="category_id">Категория</label>
                <select id="category_id" name="category_id">
                    <option value="">Любая</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="in_stock">Наличие</label>
                <select id="in_stock" name="in_stock">
                    <option value="">Любое</option>
                    <option value="1" @selected(request('in_stock') === '1')>В наличии</option>
                    <option value="0" @selected(request('in_stock') === '0')>Нет в наличии</option>
                </select>
            </div>
            <div>
                <label for="rating_from">Рейтинг от</label>
                <input type="number" step="0.1" min="0" max="5" id="rating_from" name="rating_from" value="{{ request('rating_from') }}">
            </div>
            <div>
                <label for="sort">Сортировка</label>
                <select id="sort" name="sort">
                    <option value="newest" @selected(request('sort', 'newest') === 'newest')>Сначала новые</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Цена: по возрастанию</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Цена: по убыванию</option>
                    <option value="rating_desc" @selected(request('sort') === 'rating_desc')>Рейтинг</option>
                </select>
            </div>
            <div>
                <label for="per_page">На странице</label>
                <select id="per_page" name="per_page">
                    @foreach([10, 15, 25, 50] as $size)
                        <option value="{{ $size }}" @selected((int) request('per_page', 15) === $size)>{{ $size }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit">Применить</button>
            </div>
            <div>
                <button type="button" class="secondary" onclick="window.location='{{ route('products.index') }}'">Сбросить</button>
            </div>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Цена</th>
                <th>Категория</th>
                <th>Наличие</th>
                <th>Рейтинг</th>
                <th>Создан</th>
            </tr>
            </thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format((float) $product->price, 2) }} ₽</td>
                    <td>{{ $product->category?->name ?? 'Без категории' }}</td>
                    <td class="{{ $product->in_stock ? 'stock-yes' : 'stock-no' }}">{{ $product->in_stock ? 'Да' : 'Нет' }}</td>
                    <td>{{ number_format($product->rating, 1) }}</td>
                    <td>{{ $product->created_at?->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">По выбранным фильтрам ничего не найдено.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $products->links('pagination.products') }}
        </div>
    </div>
</div>
</body>
</html>
