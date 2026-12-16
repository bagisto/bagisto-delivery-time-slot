import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));

const STATE_PATH = path.resolve(__dirname, "../../.state/integration-run.json");

export type SeededProduct = {
    sku: string;
    name: string;
    urlKey: string;
    price: number;
    id?: string;
};

export type Customer = {
    firstName: string;
    lastName: string;
    email: string;
    password: string;
};

export type RunState = {
    products: Record<string, SeededProduct>;
    customers: Record<string, Customer>;
    orders: Record<string, string>;
    documents: Record<string, string>;
    slot?: { date: string; start: string; end: string };
};

/**
 * Data one spec seeds for the ones after it. The specs run serially in file order, so the store
 * built by the setup spec is read back from here rather than rebuilt in every file.
 */
export function readState(): RunState {
    if (! fs.existsSync(STATE_PATH)) {
        return { products: {}, customers: {}, orders: {}, documents: {} };
    }

    return JSON.parse(fs.readFileSync(STATE_PATH, "utf-8"));
}

export function writeState(update: (state: RunState) => void): RunState {
    const state = readState();

    update(state);

    fs.mkdirSync(path.dirname(STATE_PATH), { recursive: true });

    fs.writeFileSync(STATE_PATH, JSON.stringify(state, null, 2));

    return state;
}

export function resetState(): void {
    fs.mkdirSync(path.dirname(STATE_PATH), { recursive: true });

    fs.writeFileSync(STATE_PATH, JSON.stringify({ products: {}, customers: {}, orders: {}, documents: {} }, null, 2));
}

/**
 * A value unique to this run, for names, SKUs and e-mail addresses.
 */
export function uniqueSuffix(): string {
    return `${Date.now().toString(36)}${Math.floor(Math.random() * 1000)}`;
}

/**
 * The seeded state, failing loudly when the setup spec has not run.
 */
export function requireState(): RunState {
    const state = readState();

    if (! Object.keys(state.products).length) {
        throw new Error("No seeded integration data found: run 01-setup.integration.ts first (the suite runs in file order).");
    }

    return state;
}
