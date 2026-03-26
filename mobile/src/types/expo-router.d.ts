import "expo-router/entry";

declare module "expo-router" {
  export interface LinkProps {
    href: string;
    children?: React.ReactNode;
  }
}