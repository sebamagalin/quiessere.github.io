import type React from "react"
import type { Metadata } from "next"
import { Inter } from "next/font/google"
import "./globals.css"
import Link from "next/link"
import Image from "next/image"
import { ShoppingBag, Menu, Instagram, Facebook, Twitter } from "lucide-react"

import { Button } from "@/components/ui/button"
import { Sheet, SheetContent, SheetTrigger } from "@/components/ui/sheet"
import { ThemeProvider } from "@/components/theme-provider"

const inter = Inter({ subsets: ["latin"] })

export const metadata: Metadata = {
  title: "QUIESSERE - Una pausa con propósito",
  description:
    "Descubre QUIESSERE, donde la tranquilidad se une al ser. Productos artesanales que reconectan con lo esencial a través de una pausa con propósito.",
    generator: 'v0.app'
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode
}>) {
  return (
    <html lang="es">
      <body className={inter.className}>
        <ThemeProvider attribute="class" defaultTheme="light" enableSystem disableTransitionOnChange>
          <div className="flex min-h-screen flex-col">
            <header className="sticky top-0 z-50 w-full border-b bg-white">
              <div className="container flex h-16 items-center px-4 sm:px-6">
                <Sheet>
                  <SheetTrigger asChild>
                    <Button variant="ghost" size="icon" className="mr-2 md:hidden">
                      <Menu className="h-6 w-6" />
                      <span className="sr-only">Toggle Menu</span>
                    </Button>
                  </SheetTrigger>
                  <SheetContent side="left" className="w-[300px] sm:w-[400px]">
                    <div className="mb-8 flex justify-center">
                      <Image src="/images/logo.png" alt="QUIESSERE" width={180} height={60} />
                    </div>
                    <nav className="flex flex-col gap-4">
                      <Link href="/" className="text-lg font-medium transition-colors hover:text-[#69aba1]">
                        Inicio
                      </Link>
                      <Link href="/productos" className="text-lg font-medium transition-colors hover:text-[#69aba1]">
                        Productos
                      </Link>
                      <Link href="/tratamientos" className="text-lg font-medium transition-colors hover:text-[#69aba1]">
                        Tratamientos
                      </Link>
                      <Link
                        href="/recomendaciones"
                        className="text-lg font-medium transition-colors hover:text-[#69aba1]"
                      >
                        Recomendaciones
                      </Link>
                      <Link href="/consejos" className="text-lg font-medium transition-colors hover:text-[#69aba1]">
                        Consejos
                      </Link>
                      <Link href="/contacto" className="text-lg font-medium transition-colors hover:text-[#69aba1]">
                        Contacto
                      </Link>
                    </nav>
                  </SheetContent>
                </Sheet>
                <Link href="/" className="mr-6 flex items-center space-x-2">
                  <Image src="/images/logo.png" alt="QUIESSERE" width={150} height={50} className="hidden md:block" />
                  <span className="text-xl font-bold text-[#69aba1] md:hidden">QUIESSERE</span>
                </Link>
                <nav className="hidden md:flex md:flex-1 md:items-center md:justify-center md:space-x-6">
                  <Link href="/" className="text-sm font-medium transition-colors hover:text-[#69aba1]">
                    Inicio
                  </Link>
                  <Link href="/productos" className="text-sm font-medium transition-colors hover:text-[#69aba1]">
                    Productos
                  </Link>
                  <Link href="/tratamientos" className="text-sm font-medium transition-colors hover:text-[#69aba1]">
                    Tratamientos
                  </Link>
                  <Link href="/recomendaciones" className="text-sm font-medium transition-colors hover:text-[#69aba1]">
                    Recomendaciones
                  </Link>
                  <Link href="/consejos" className="text-sm font-medium transition-colors hover:text-[#69aba1]">
                    Consejos
                  </Link>
                  <Link href="/contacto" className="text-sm font-medium transition-colors hover:text-[#69aba1]">
                    Contacto
                  </Link>
                </nav>
                <div className="flex flex-1 items-center justify-end space-x-4">
                  <Link href="/carrito">
                    <Button variant="ghost" size="icon">
                      <ShoppingBag className="h-5 w-5" />
                      <span className="sr-only">Carrito</span>
                    </Button>
                  </Link>
                </div>
              </div>
            </header>
            {children}
            <footer className="border-t bg-[#69aba1]/5">
              <div className="container px-4 py-12 md:px-6">
                <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                  <div className="space-y-4">
                    <div className="flex justify-start">
                      <Image src="/images/logo.png" alt="QUIESSERE" width={150} height={50} />
                    </div>
                    <p className="text-sm text-gray-700">
                      Productos artesanales para el cuidado de la piel, elaborados con ingredientes naturales que
                      reconectan con lo esencial a través de una pausa con propósito.
                    </p>
                    <div className="flex space-x-4">
                      <Link href="#" className="text-gray-500 hover:text-[#69aba1]">
                        <Instagram className="h-5 w-5" />
                        <span className="sr-only">Instagram</span>
                      </Link>
                      <Link href="#" className="text-gray-500 hover:text-[#69aba1]">
                        <Facebook className="h-5 w-5" />
                        <span className="sr-only">Facebook</span>
                      </Link>
                      <Link href="#" className="text-gray-500 hover:text-[#69aba1]">
                        <Twitter className="h-5 w-5" />
                        <span className="sr-only">Twitter</span>
                      </Link>
                    </div>
                  </div>
                  <div className="space-y-4">
                    <h3 className="text-lg font-bold text-[#69aba1]">Productos</h3>
                    <ul className="space-y-2 text-sm text-gray-700">
                      <li>
                        <Link href="/productos" className="hover:text-[#69aba1]">
                          Jabones
                        </Link>
                      </li>
                      <li>
                        <Link href="/productos" className="hover:text-[#69aba1]">
                          Desodorantes
                        </Link>
                      </li>
                      <li>
                        <Link href="/productos" className="hover:text-[#69aba1]">
                          Protección Solar
                        </Link>
                      </li>
                      <li>
                        <Link href="/productos" className="hover:text-[#69aba1]">
                          Bálsamos Labiales
                        </Link>
                      </li>
                    </ul>
                  </div>
                  <div className="space-y-4">
                    <h3 className="text-lg font-bold text-[#69aba1]">Enlaces</h3>
                    <ul className="space-y-2 text-sm text-gray-700">
                      <li>
                        <Link href="/sobre-nosotros" className="hover:text-[#69aba1]">
                          Sobre Nosotros
                        </Link>
                      </li>
                      <li>
                        <Link href="/tratamientos" className="hover:text-[#69aba1]">
                          Tratamientos
                        </Link>
                      </li>
                      <li>
                        <Link href="/consejos" className="hover:text-[#69aba1]">
                          Blog y Consejos
                        </Link>
                      </li>
                      <li>
                        <Link href="/contacto" className="hover:text-[#69aba1]">
                          Contacto
                        </Link>
                      </li>
                    </ul>
                  </div>
                  <div className="space-y-4">
                    <h3 className="text-lg font-bold text-[#69aba1]">Contacto</h3>
                    <ul className="space-y-2 text-sm text-gray-700">
                      <li>servicio@quiessere.com</li>
                      <li>WhatsApp: 3128287624</li>
                      <li>Instagram: quiessere</li>
                      <li>Sitio Web: quiessere.infinityfreeapp.com</li>
                    </ul>
                  </div>
                </div>
                <div className="mt-12 border-t border-gray-200 pt-6 text-center text-sm text-gray-500">
                  <p>&copy; {new Date().getFullYear()} QUIESSERE. Todos los derechos reservados.</p>
                </div>
              </div>
            </footer>
          </div>
        </ThemeProvider>
      </body>
    </html>
  )
}
