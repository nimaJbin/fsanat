const storagePrefix = 'fsanat.table.columns.';

const readState = (key) => {
    try {
        return JSON.parse(localStorage.getItem(key) || '{}');
    } catch {
        return {};
    }
};

const writeState = (key, state) => {
    try {
        localStorage.setItem(key, JSON.stringify(state));
    } catch {
        // ignore storage failures (private mode, quota)
    }
};

document.querySelectorAll('[data-ui-table]').forEach((table) => {
    const toggles = table.querySelectorAll('[data-column-toggle]');

    if (!toggles.length) {
        return;
    }

    const storageKey = storagePrefix + table.dataset.uiTable;
    const state = readState(storageKey);

    const applyColumn = (column, visible) => {
        table.querySelectorAll(`[data-column="${CSS.escape(column)}"]`).forEach((cell) => {
            cell.hidden = !visible;
        });
    };

    toggles.forEach((toggle) => {
        const column = toggle.dataset.columnToggle;

        if (state[column] === false) {
            toggle.checked = false;
            applyColumn(column, false);
        }

        toggle.addEventListener('change', () => {
            applyColumn(column, toggle.checked);
            state[column] = toggle.checked;
            writeState(storageKey, state);
        });
    });
});