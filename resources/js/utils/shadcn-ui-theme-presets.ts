export type ThemePreset = {
  label: string;
  styles: {
    light: Record<string, string>;
    dark: Record<string, string>;
  };
};

export const shadcnThemePresets: Record<string, ThemePreset> = {
  "default": {
    label: "Default",
    styles: {
      light: {
        background: "oklch(1 0 0)",
        foreground: "oklch(0.145 0 0)",
        card: "oklch(1 0 0)",
        "card-foreground": "oklch(0.145 0 0)",
        popover: "oklch(1 0 0)",
        "popover-foreground": "oklch(0.145 0 0)",
        primary: "oklch(0.205 0 0)",
        "primary-foreground": "oklch(0.985 0 0)",
        secondary: "oklch(0.97 0 0)",
        "secondary-foreground": "oklch(0.205 0 0)",
        muted: "oklch(0.97 0 0)",
        "muted-foreground": "oklch(0.556 0 0)",
        accent: "oklch(0.97 0 0)",
        "accent-foreground": "oklch(0.205 0 0)",
        destructive: "oklch(0.577 0.245 27.325)",
        "destructive-foreground": "oklch(0.98 0 0)",
        border: "oklch(0.922 0 0)",
        input: "oklch(0.922 0 0)",
        ring: "oklch(0.708 0 0)",
        "chart-1": "oklch(0.646 0.222 41.116)",
        "chart-2": "oklch(0.6 0.118 184.704)",
        "chart-3": "oklch(0.398 0.07 227.392)",
        "chart-4": "oklch(0.828 0.189 84.429)",
        "chart-5": "oklch(0.769 0.188 70.08)",
        radius: "0.625rem",
      },
      dark: {
        background: "oklch(0.145 0 0)",
        foreground: "oklch(0.985 0 0)",
        card: "oklch(0.205 0 0)",
        "card-foreground": "oklch(0.985 0 0)",
        popover: "oklch(0.269 0 0)",
        "popover-foreground": "oklch(0.985 0 0)",
        primary: "oklch(0.922 0 0)",
        "primary-foreground": "oklch(0.205 0 0)",
        secondary: "oklch(0.269 0 0)",
        "secondary-foreground": "oklch(0.985 0 0)",
        muted: "oklch(0.269 0 0)",
        "muted-foreground": "oklch(0.708 0 0)",
        accent: "oklch(0.371 0 0)",
        "accent-foreground": "oklch(0.985 0 0)",
        destructive: "oklch(0.704 0.191 22.216)",
        "destructive-foreground": "oklch(0.98 0 0)",
        border: "oklch(1 0 0 / 10%)",
        input: "oklch(1 0 0 / 15%)",
        ring: "oklch(0.556 0 0)",
        "chart-1": "oklch(0.488 0.243 264.376)",
        "chart-2": "oklch(0.696 0.17 162.48)",
        "chart-3": "oklch(0.769 0.188 70.08)",
        "chart-4": "oklch(0.627 0.265 303.9)",
        "chart-5": "oklch(0.645 0.246 16.439)",
        radius: "0.625rem",
      }
    }
  },
  "blue": {
    label: "Blue",
    styles: {
      light: {
        primary: "oklch(0.588 0.158 241.966)",
        "primary-foreground": "oklch(0.985 0 0)",
        ring: "oklch(0.588 0.158 241.966)",
      },
      dark: {
        primary: "oklch(0.707 0.165 254.624)",
        "primary-foreground": "oklch(0.205 0 0)",
        ring: "oklch(0.707 0.165 254.624)",
      }
    }
  },
  "green": {
    label: "Green",
    styles: {
      light: {
        primary: "oklch(0.627 0.194 149.214)",
        "primary-foreground": "oklch(0.985 0 0)",
        ring: "oklch(0.627 0.194 149.214)",
      },
      dark: {
        primary: "oklch(0.723 0.219 149.579)",
        "primary-foreground": "oklch(0.205 0 0)",
        ring: "oklch(0.723 0.219 149.579)",
      }
    }
  },
  "red": {
    label: "Red",
    styles: {
      light: {
        primary: "oklch(0.577 0.245 27.325)",
        "primary-foreground": "oklch(0.985 0 0)",
        ring: "oklch(0.577 0.245 27.325)",
      },
      dark: {
        primary: "oklch(0.605 0.257 28.113)",
        "primary-foreground": "oklch(0.985 0 0)",
        ring: "oklch(0.605 0.257 28.113)",
      }
    }
  },
  "rose": {
    label: "Rose",
    styles: {
      light: {
        primary: "oklch(0.577 0.245 27.325)",
        "primary-foreground": "oklch(0.985 0 0)",
        ring: "oklch(0.577 0.245 27.325)",
      },
      dark: {
        primary: "oklch(0.605 0.257 28.113)",
        "primary-foreground": "oklch(0.985 0 0)",
        ring: "oklch(0.605 0.257 28.113)",
      }
    }
  }
};
