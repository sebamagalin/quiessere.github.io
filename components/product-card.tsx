"use client"

import Image from "next/image"
import Link from "next/link"
import { Star } from "lucide-react"

import { Button } from "@/components/ui/button"
import { Card, CardContent, CardFooter } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"

interface Product {
  id: number
  name: string
  description: string
  price: number
  image: string
  rating: number
  reviews: number
  category: string
  isPopular?: boolean
}

interface ProductCardProps {
  product: Product
}

export default function ProductCard({ product }: ProductCardProps) {
  return (
    <Card className="overflow-hidden border-[#b0cccb]">
      <div className="relative">
        <Link href={`/productos/${product.id}`}>
          <Image
            src={product.image || "/placeholder.svg"}
            alt={product.name}
            width={300}
            height={300}
            className="h-[200px] w-full object-cover transition-transform hover:scale-105"
          />
        </Link>
        {product.isPopular && (
          <Badge className="absolute right-2 top-2 bg-[#e2ccc6] hover:bg-[#e2ccc6]/80">Popular</Badge>
        )}
      </div>
      <CardContent className="p-4">
        <div className="mb-2 text-sm text-gray-500">{product.category}</div>
        <h3 className="mb-2 text-lg font-bold text-[#606c38]">{product.name}</h3>
        <p className="mb-2 text-sm text-gray-700 line-clamp-2">{product.description}</p>
        <div className="flex items-center">
          <div className="flex items-center">
            <Star className="h-4 w-4 fill-current text-yellow-500" />
            <span className="ml-1 text-sm font-medium">{product.rating}</span>
          </div>
          <span className="mx-2 text-gray-300">|</span>
          <span className="text-sm text-gray-500">{product.reviews} reseñas</span>
        </div>
        <div className="mt-2 text-lg font-bold">${product.price} MXN</div>
      </CardContent>
      <CardFooter className="p-4 pt-0">
        <Button className="w-full bg-[#606c38] hover:bg-[#606c38]/90">Añadir al Carrito</Button>
      </CardFooter>
    </Card>
  )
}
