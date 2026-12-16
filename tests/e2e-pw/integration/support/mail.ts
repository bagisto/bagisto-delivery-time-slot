import { expect, test, type APIRequestContext } from "@playwright/test";

const MAILHOG_API_URL = process.env.MAILHOG_API_URL?.replace(/\/+$/, "");

type MailHogPart = {
    Headers: Record<string, string[]>;
    Body: string;
    MIME?: { Parts?: MailHogPart[] } | null;
};

type MailHogMessage = {
    Content: MailHogPart;
    MIME?: { Parts?: MailHogPart[] } | null;
};

export type ReceivedMail = {
    subject: string;
    body: string;
};

/**
 * Whether the run has a MailHog instance to read the store's mail from.
 */
export function mailCatcherConfigured(): boolean {
    return !! MAILHOG_API_URL;
}

/**
 * Skip the calling test when no mail catcher is configured.
 */
export function requireMailCatcher(): void {
    test.skip(! MAILHOG_API_URL, "Set MAILHOG_API_URL to assert the e-mails the store sends.");
}

function decodeQuotedPrintable(text: string): string {
    const bytes = text
        .replace(/=\r?\n/g, "")
        .replace(/=([0-9A-F]{2})/gi, (_, hex) => String.fromCharCode(parseInt(hex, 16)));

    return Buffer.from(bytes, "latin1").toString("utf-8");
}

function decodePart(part: MailHogPart): string {
    const nested = part.MIME?.Parts ?? [];

    if (nested.length) {
        return nested.map(decodePart).join("\n");
    }

    const encoding = (part.Headers["Content-Transfer-Encoding"]?.[0] ?? "").toLowerCase();

    if (encoding === "quoted-printable") {
        return decodeQuotedPrintable(part.Body);
    }

    if (encoding === "base64") {
        return Buffer.from(part.Body.replace(/\s+/g, ""), "base64").toString("utf-8");
    }

    return part.Body;
}

function decodeSubject(subject: string): string {
    return subject.replace(/=\?utf-8\?([QB])\?(.*?)\?=/gi, (_, kind, value) => kind.toUpperCase() === "B"
        ? Buffer.from(value, "base64").toString("utf-8")
        : decodeQuotedPrintable(value.replace(/_/g, " ")));
}

/**
 * Every message delivered to an address, newest first.
 */
export async function mailsTo(request: APIRequestContext, address: string): Promise<ReceivedMail[]> {
    const response = await request.get(`${MAILHOG_API_URL}/api/v2/search`, {
        params: { kind: "to", query: address, limit: "50" },
    });

    expect(response.ok()).toBeTruthy();

    const { items } = (await response.json()) as { items: MailHogMessage[] };

    return items.map((message) => ({
        subject: decodeSubject(message.Content.Headers.Subject?.[0] ?? ""),
        body: message.MIME?.Parts?.length
            ? message.MIME.Parts.map(decodePart).join("\n")
            : decodePart(message.Content),
    }));
}

/**
 * Wait for a message to an address whose subject matches, and return it.
 */
export async function waitForMail(request: APIRequestContext, address: string, subject: RegExp): Promise<ReceivedMail> {
    let found: ReceivedMail | undefined;

    await expect.poll(async () => {
        found = (await mailsTo(request, address)).find((mail) => subject.test(mail.subject));

        return !! found;
    }, {
        message: `an e-mail to ${address} with a subject matching ${subject}`,
        timeout: 30_000,
    }).toBe(true);

    return found!;
}
