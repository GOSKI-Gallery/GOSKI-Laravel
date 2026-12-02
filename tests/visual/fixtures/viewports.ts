export const viewports = {
  desktop1440: { width: 1440, height: 900 },
  desktop1024: { width: 1024, height: 768 },
  tablet768: { width: 768, height: 1024 },
  mobile390: { width: 390, height: 844 },
} as const;

export type ViewportName = keyof typeof viewports;

export const breakpoints: ViewportName[] = ['desktop1440', 'desktop1024', 'tablet768', 'mobile390'];
