import { siteLocale } from "../locale";

function localeTag(): string {
  return siteLocale().replace("_", "-");
}

export function formatNumber(value: number): string {
  return new Intl.NumberFormat(localeTag()).format(value);
}

export function parseNumber(raw: string): number | null {
  const digits = raw.replace(/[^\d.-]/g, "");
  if (digits === "" || digits === "-" || digits === ".") return null;
  const n = Number(digits);
  return Number.isFinite(n) ? n : null;
}

export function formatPercent(value: number): string {
  return new Intl.NumberFormat(localeTag(), { style: "percent", maximumFractionDigits: 2 }).format(value);
}

export function formatFileSize(bytes: number): string {
  if (bytes < 1024) return `${bytes} B`;
  const units = ["KB", "MB", "GB", "TB"];
  let n = bytes / 1024;
  let i = 0;
  while (n >= 1024 && i < units.length - 1) {
    n /= 1024;
    i += 1;
  }
  return `${formatNumber(Math.round(n * 10) / 10)} ${units[i]}`;
}

export function formatCurrency(value: number, currency: string): string {
  if (!currency) return formatNumber(value);
  try {
    return new Intl.NumberFormat(localeTag(), { style: "currency", currency }).format(value);
  } catch {
    return `${formatNumber(value)} ${currency}`;
  }
}
