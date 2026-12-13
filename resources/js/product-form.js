export default function productForm({ ingredients, rows, sellingPrice }) {
    return {
        ingredients,
        rows,
        nextKey: rows.length,
        sellingPrice: Number(sellingPrice),
        addRow() {
            this.rows.push({ _key: this.nextKey++, bahan_baku_id: '', quantity: '', unit: 'gram' });
        },
        ingredientFor(row) {
            return this.ingredients.find((ingredient) => Number(ingredient.id) === Number(row.bahan_baku_id));
        },
        compatible(ingredient, unit) {
            if (!ingredient) return true;
            return ingredient.unit === unit ||
                (ingredient.unit === 'kg' && unit === 'gram') ||
                (ingredient.unit === 'liter' && unit === 'ml');
        },
        setDefaultUnit(row) {
            const ingredient = this.ingredientFor(row);
            if (!ingredient) return;
            if (ingredient.unit === 'kg') row.unit = 'gram';
            else if (ingredient.unit === 'liter') row.unit = 'ml';
            else if (['gram', 'ml', 'pcs'].includes(ingredient.unit)) row.unit = ingredient.unit;
            else row.unit = 'pcs';
        },
        get hasInvalidRows() {
            return this.rows.some((row) => {
                const ingredient = this.ingredientFor(row);
                return !ingredient || !(Number(row.quantity) > 0) || !this.compatible(ingredient, row.unit);
            });
        },
        get estimatedHpp() {
            return this.rows.reduce((total, row) => {
                const ingredient = this.ingredientFor(row);
                const quantity = Number(row.quantity);
                if (!ingredient || !(quantity > 0) || !this.compatible(ingredient, row.unit)) return total;

                let unitPrice = ingredient.purchase_price;
                if ((ingredient.unit === 'kg' && row.unit === 'gram') ||
                    (ingredient.unit === 'liter' && row.unit === 'ml')) {
                    unitPrice /= 1000;
                }
                return total + quantity * unitPrice;
            }, 0);
        },
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 2,
            }).format(value || 0);
        },
    };
}
