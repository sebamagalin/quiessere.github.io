import Image from "next/image"
import { Star } from "lucide-react"

import { Card, CardContent } from "@/components/ui/card"

interface TestimonialCardProps {
  name: string
  testimonial: string
  image: string
  rating: number
}

export default function TestimonialCard({ name, testimonial, image, rating }: TestimonialCardProps) {
  return (
    <Card className="border-[#e2ccc6]">
      <CardContent className="p-6">
        <div className="flex items-center space-x-4">
          <Image
            src={image || "/placeholder.svg"}
            alt={name}
            width={60}
            height={60}
            className="rounded-full object-cover"
          />
          <div>
            <h3 className="font-bold text-[#69aba1]">{name}</h3>
            <div className="flex">
              {Array.from({ length: 5 }).map((_, i) => (
                <Star key={i} className={`h-4 w-4 ${i < rating ? "fill-current text-yellow-500" : "text-gray-300"}`} />
              ))}
            </div>
          </div>
        </div>
        <p className="mt-4 text-gray-700">{testimonial}</p>
      </CardContent>
    </Card>
  )
}
